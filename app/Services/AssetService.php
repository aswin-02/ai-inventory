<?php

namespace App\Services;

use App\Models\Asset;
use App\Models\Employee;
use Illuminate\Support\Str;

class AssetService
{
    // ──────────────────────────────────────────────
    // FUNCTION DISPATCHER
    // Validates the AI's parsed intent and routes
    // to the appropriate service method.
    // ──────────────────────────────────────────────

    /**
     * Dispatch a parsed Gemini function_call to the right service method.
     *
     * @param  array $intent  The decoded JSON from GeminiService::parseIntent()
     * @return array          Structured response with 'status', 'message', 'data'
     */
    public function dispatch(array $intent): array
    {
        // ── AI returned a controlled error (e.g., missing params) ──
        if (isset($intent['error'])) {
            return $this->response('error', $intent['error']);
        }

        // ── Unexpected raw error from GeminiService ──
        if (isset($intent['raw_error'])) {
            return $this->response('error', 'AI service error: ' . $intent['raw_error']);
        }

        // ── Validate function_call structure ──
        if (!isset($intent['function_call']['name'])) {
            return $this->response('error', 'Invalid AI response: missing function name.');
        }

        $name = $intent['function_call']['name'];
        $args = $intent['function_call']['arguments'] ?? [];

        // ── Route to handler ──
        return match ($name) {
            'assign_asset'            => $this->assignAsset($args),
            'get_unassigned_assets'   => $this->getUnassignedAssets(),
            'mark_asset_damaged'      => $this->markAssetDamaged($args),
            'get_assets_by_employee'  => $this->getAssetsByEmployee($args),
            default                   => $this->response('error', "Unknown function: {$name}"),
        };
    }

    // ──────────────────────────────────────────────
    // FUNCTION 1: assign_asset
    // ──────────────────────────────────────────────

    private function assignAsset(array $args): array
    {
        $employeeName = trim($args['employee_name'] ?? '');
        $assetType    = strtolower(trim($args['asset_type'] ?? ''));
        $assetName    = trim($args['asset_name'] ?? '');   // optional

        if (!$employeeName || !$assetType) {
            return $this->response('error', 'Missing employee name or asset type.');
        }

        // Resolve employee (fuzzy case-insensitive match)
        $employee = Employee::whereRaw('LOWER(name) = ?', [strtolower($employeeName)])->first();
        if (!$employee) {
            return $this->response('error', "Employee \"{$employeeName}\" not found in the system. Please add the employee first.");
        }

        // ── Strategy A: match by specific asset name ──
        if ($assetName !== '') {
            // Find ANY asset with this name (available or not)
            $namedAsset = Asset::whereRaw('LOWER(name) LIKE ?', ['%' . strtolower($assetName) . '%'])
                               ->first();

            if (!$namedAsset) {
                return $this->response('error', "No asset matching \"{$assetName}\" was found in the system.");
            }

            if (!$namedAsset->isAvailable()) {
                $reason = match ($namedAsset->status) {
                    'assigned' => $namedAsset->employee
                        ? "It is currently assigned to **{$namedAsset->employee->name}**."
                        : "It is currently assigned to someone.",
                    'damaged'  => "It is currently marked as damaged.",
                    default    => "Its current status is \"{$namedAsset->status}\".",
                };
                return $this->response(
                    'error',
                    "**{$namedAsset->name}** (#{$namedAsset->id}) is not available. {$reason}"
                );
            }

            // Assign the named unit
            $namedAsset->update([
                'status'      => 'assigned',
                'employee_id' => $employee->id,
            ]);

            return $this->response('success',
                "✅ **{$namedAsset->name}** (#{$namedAsset->id}) has been assigned to **{$employee->name}**.", [
                    'asset'    => $this->formatAsset($namedAsset->fresh(['employee'])),
                    'employee' => ['id' => $employee->id, 'name' => $employee->name],
                ]);
        }

        // ── Strategy B: match by type only (any available unit) ──
        $asset = Asset::where('status', 'available')
                      ->whereRaw('LOWER(type) = ?', [$assetType])
                      ->first();

        if (!$asset) {
            return $this->response('error', "No available {$assetType} found. All units may be assigned or damaged.");
        }

        $asset->update([
            'status'      => 'assigned',
            'employee_id' => $employee->id,
        ]);

        return $this->response('success',
            "✅ **{$asset->name}** (#{$asset->id}) has been assigned to **{$employee->name}**.", [
                'asset'    => $this->formatAsset($asset->fresh(['employee'])),
                'employee' => ['id' => $employee->id, 'name' => $employee->name],
            ]);
    }

    // ──────────────────────────────────────────────
    // FUNCTION 2: get_unassigned_assets
    // ──────────────────────────────────────────────

    private function getUnassignedAssets(): array
    {
        $assets = Asset::where('status', 'available')->orderBy('type')->get();

        if ($assets->isEmpty()) {
            return $this->response('success', 'No unassigned assets found. All assets are currently assigned or damaged.', ['assets' => []]);
        }

        return $this->response('success', "Found **{$assets->count()}** available asset(s).", [
            'assets' => $assets->map(fn($a) => $this->formatAsset($a))->values()->toArray(),
        ]);
    }

    // ──────────────────────────────────────────────
    // FUNCTION 3: mark_asset_damaged
    // ──────────────────────────────────────────────

    private function markAssetDamaged(array $args): array
    {
        $assetId = $args['asset_id'] ?? null;

        if (!$assetId || !is_numeric($assetId)) {
            return $this->response('error', 'Invalid or missing asset ID.');
        }

        $asset = Asset::find((int) $assetId);
        if (!$asset) {
            return $this->response('error', "Asset with ID #{$assetId} not found.");
        }

        if ($asset->isDamaged()) {
            return $this->response('error', "Asset **{$asset->name}** (#{$asset->id}) is already marked as damaged.");
        }

        $previousEmployee = $asset->employee?->name;

        $asset->update([
            'status'      => 'damaged',
            'employee_id' => null,
        ]);

        $msg = "⚠️ **{$asset->name}** (#{$asset->id}) has been marked as damaged.";
        if ($previousEmployee) {
            $msg .= " It has been unassigned from **{$previousEmployee}**.";
        }

        return $this->response('success', $msg, [
            'asset' => $this->formatAsset($asset->fresh()),
        ]);
    }

    // ──────────────────────────────────────────────
    // FUNCTION 4: get_assets_by_employee
    // ──────────────────────────────────────────────

    private function getAssetsByEmployee(array $args): array
    {
        $employeeName = trim($args['employee_name'] ?? '');

        if (!$employeeName) {
            return $this->response('error', 'Missing employee name.');
        }

        $employee = Employee::whereRaw('LOWER(name) = ?', [strtolower($employeeName)])->first();
        if (!$employee) {
            return $this->response('error', "Employee \"{$employeeName}\" not found in the system.");
        }

        $assets = Asset::where('employee_id', $employee->id)->get();

        if ($assets->isEmpty()) {
            return $this->response('success', "**{$employee->name}** currently has no assets assigned.", [
                'employee' => ['id' => $employee->id, 'name' => $employee->name],
                'assets'   => [],
            ]);
        }

        return $this->response('success', "**{$employee->name}** has **{$assets->count()}** asset(s) assigned.", [
            'employee' => ['id' => $employee->id, 'name' => $employee->name],
            'assets'   => $assets->map(fn($a) => $this->formatAsset($a))->values()->toArray(),
        ]);
    }

    // ──────────────────────────────────────────────
    // HELPERS
    // ──────────────────────────────────────────────

    private function formatAsset(Asset $asset): array
    {
        return [
            'id'            => $asset->id,
            'name'          => $asset->name,
            'type'          => $asset->type,
            'serial_number' => $asset->serial_number,
            'status'        => $asset->status,
            'employee'      => $asset->employee ? ['id' => $asset->employee->id, 'name' => $asset->employee->name] : null,
        ];
    }

    private function response(string $status, string $message, array $data = []): array
    {
        return compact('status', 'message', 'data');
    }
}
