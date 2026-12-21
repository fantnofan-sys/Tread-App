<?php
declare(strict_types=1);

/**
 * ============================================================================
 * TREAD CONTOUR SPEC GENERATOR — CAP GA INPUT + AUTO WT SLOPE + MARKING 1:1mm
 * ============================================================================
 */
require_once __DIR__ . '/engine_tread.php';

function h(mixed $v): string
{
    return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
}

function jsonResponse(array $payload, int $statusCode = 200): never
{
    http_response_code($statusCode);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($payload, JSON_UNESCAPED_UNICODE);
    exit;
}

function makeMarkingSlots(array $s1 = [], array $s2 = [], array $s3 = []): array
{
    return [
        ['distance' => (float)($s1['distance'] ?? 0), 'color' => (string)($s1['color'] ?? 'MERAH')],
        ['distance' => (float)($s2['distance'] ?? 0), 'color' => (string)($s2['color'] ?? 'KUNING')],
        ['distance' => (float)($s3['distance'] ?? 0), 'color' => (string)($s3['color'] ?? 'HIJAU')],
    ];
}

/** State awal bawaan (TXE055) */
function getDefaultState(): array
{
    return [
        'tread_type'   => 'asymmetric',
        'meta'         => ['die_no' => 'TTA3328-2', 'code_no' => 'TXE055', 'cap_extruder' => '200'],
        'ut_enabled'   => 1, 'ut_ga' => 2.1, 'base_enabled' => 0, 'base_ga' => 1.5,
        'wt_enabled'   => 1, 'crown_stop' => 2, 'wing_same' => 1, 'wt_bottom_r' => 6, 'wt_bottom_l' => 6, 'wt_tip_ga' => 0.5,
        'segments'     => [6, 13, 13, 14, 15, 23, 19, 19, 23, 15, 14, 13, 13, 6],
        'cap_gas'      => [0, 0, 2.2, 5.3, 5.3, 3.9, 3.4, 3.4, 3.4, 3.9, 5.3, 5.3, 2.2, 0, 0],
        'antenna'      => ['enabled' => 1, 'mode' => 'merge_ut', 'offset_cl' => 5, 'width' => 2, 'area_mode' => 'tot_ga'],
        'marking'      => ['enabled' => 1, 'side' => 'right', 'big_code' => '', 'slots' => makeMarkingSlots(['distance' => 28, 'color' => 'MERAH'])],
        'compounds'    => [
            'ant'  => ['code_no' => 'TXE055', 'compd' => '',       'length' => 1935, 'no' => 1, 'grav' => 1.175],
            'base' => ['code_no' => 'TXE055', 'compd' => '',       'length' => 1935, 'no' => 1, 'grav' => 1.114],
            'cap'  => ['code_no' => 'TXE055', 'compd' => '26A16E', 'length' => 1935, 'no' => 1, 'grav' => 1.217],
            'ut'   => ['code_no' => 'TXE055', 'compd' => 'Z149E',  'length' => 1935, 'no' => 1, 'grav' => 1.104],
            'wt'   => ['code_no' => 'TXE055', 'compd' => 'Z140E',  'length' => 1935, 'no' => 1, 'grav' => 1.098],
        ],
    ];
}

function normalizePayload(array $decoded, array $base): array
{
    $data = $base;
    $data['tread_type'] = (($decoded['tread_type'] ?? 'symmetric') === 'asymmetric') ? 'asymmetric' : 'symmetric';

    $m = $decoded['meta'] ?? [];
    $data['meta'] = [
        'die_no'       => trim((string)($m['die_no'] ?? '')),
        'code_no'      => trim((string)($m['code_no'] ?? '')),
        'cap_extruder' => (($m['cap_extruder'] ?? '200') === '150') ? '150' : '200',
    ];

    $data['ut_enabled']   = !empty($decoded['ut_enabled']) ? 1 : 0;
    $data['ut_ga']        = max(0.0, (float)($decoded['ut_ga'] ?? 0));
    $data['base_enabled'] = !empty($decoded['base_enabled']) ? 1 : 0;
    $data['base_ga']      = max(0.0, (float)($decoded['base_ga'] ?? 0));
    $data['wt_enabled']   = array_key_exists('wt_enabled', $decoded) ? (!empty($decoded['wt_enabled']) ? 1 : 0) : 1;
    $data['crown_stop']   = max(0, (int)($decoded['crown_stop'] ?? 2));
    $data['wing_same']    = array_key_exists('wing_same', $decoded) ? (!empty($decoded['wing_same']) ? 1 : 0) : 1;
    $data['wt_bottom_r']  = max(0.0, (float)($decoded['wt_bottom_r'] ?? 8));
    $data['wt_bottom_l']  = max(0.0, (float)($decoded['wt_bottom_l'] ?? $data['wt_bottom_r']));
    $data['wt_tip_ga']    = max(0.0, (float)($decoded['wt_tip_ga'] ?? 0.5));
    $data['segments']     = array_map('floatval', $decoded['segments'] ?? []);

    if (isset($decoded['cap_gas']) && is_array($decoded['cap_gas'])) {
        $data['cap_gas'] = array_map('floatval', $decoded['cap_gas']);
    } elseif (isset($decoded['tot_gas']) && is_array($decoded['tot_gas'])) {
        $lowerGa = ($data['ut_enabled'] ? $data['ut_ga'] : 0.0) + ($data['base_enabled'] ? $data['base_ga'] : 0.0);
        $totArr  = array_map('floatval', $decoded['tot_gas']);
        if (!array_key_exists('wt_tip_ga', $decoded) && !empty($totArr)) {
            $data['wt_tip_ga'] = max(0.0, (float)end($totArr));
        }
        $data['cap_gas'] = array_map(static fn(float $tg): float => round(max(0.0, $tg - $lowerGa), 2), $totArr);
    }

    $ant = $decoded['antenna'] ?? [];
    $data['antenna'] = [
        'enabled'   => !empty($ant['enabled']) ? 1 : 0,
        'mode'      => (($ant['mode'] ?? 'merge_ut') === 'standalone') ? 'standalone' : 'merge_ut',
        'offset_cl' => (float)($ant['offset_cl'] ?? 0),
        'width'     => max(0.0, (float)($ant['width'] ?? 2)),
        'area_mode' => (($ant['area_mode'] ?? 'tot_ga') === 'cap_ga') ? 'cap_ga' : 'tot_ga',
    ];

    $mk = $decoded['marking'] ?? $base['marking'];
    $rawSlots = is_array($mk['slots'] ?? null) ? array_values($mk['slots']) : [];
    $slots = [];
    $defCols = ['MERAH', 'ORANGE', 'HIJAU'];
    for ($i = 0; $i < 3; $i++) {
        $s = $rawSlots[$i] ?? [];
        $col = strtoupper(trim((string)($s['color'] ?? $defCols[$i])));
        if ($col === 'ORANYE') $col = 'ORANGE';
        $slots[] = ['distance' => max(0.0, (float)($s['distance'] ?? 0)), 'color' => $col];
    }
    $data['marking'] = [
        'enabled'  => array_key_exists('enabled', $mk) ? (!empty($mk['enabled']) ? 1 : 0) : 1,
        'side'     => (($mk['side'] ?? 'right') === 'left') ? 'left' : 'right',
        'big_code' => trim((string)($mk['big_code'] ?? '')),
        'slots'    => $slots,
    ];

    $headerCode = $data['meta']['code_no'];
    $comps      = $decoded['compounds'] ?? [];
    foreach (['ant', 'base', 'cap', 'ut', 'wt'] as $ck) {
        $c = $comps[$ck] ?? $base['compounds'][$ck];
        $data['compounds'][$ck] = [
            'code_no' => $headerCode !== '' ? $headerCode : trim((string)($c['code_no'] ?? '')),
            'compd'   => trim((string)($c['compd'] ?? '')),
            'length'  => (float)($c['length'] ?? 0),
            'no'      => (int)($c['no'] ?? 1),
            'grav'    => (float)($c['grav'] ?? 1.0),
        ];
    }
    return $data;
}

function renderTreadSheetHtml(array $data, array $res, string $svgSheet, string $svgMarkingPrint): string
{
    $rows      = $res['table_rows'] ?? [];
    $utGaTxt   = number_format((float)$res['ut_ga'], 1, '.', '');
    $utWTxt    = rtrim(rtrim(number_format((float)$res['ut_width'], 1, '.', ''), '0'), '.');
    $baseGaTxt = number_format((float)$res['base_ga'], 1, '.', '');
    $baseWTxt  = rtrim(rtrim(number_format((float)$res['base_width'], 1, '.', ''), '0'), '.');
    $mkSide    = $res['marking']['side'] ?? 'right';
    $leftTag   = ($mkSide === 'left') ? 'LETTER'  : 'MARKING';
    $rightTag  = ($mkSide === 'left') ? 'MARKING' : 'LETTER';

    $showBaseFoot = !empty($res['base_enabled']) && (float)$res['base_ga'] > 0;
    $showUtFoot   = !empty($res['ut_enabled']) && (float)$res['ut_ga'] > 0;

    ob_start();
    ?>
    <div class="spec-sheet">
        <table class="spec-table">
            <thead>
                <tr>
                    <th style="width:18%;">TREAD SLAB</th>
                    <th style="width:11%;">CODE NO.</th>
                    <th style="width:15%;">COMP'D</th>
                    <th style="width:9%;">WIDTH</th>
                    <th style="width:9%;">LENGTH</th>
                    <th style="width:11%;">Sec.Area cm&sup2;</th>
                    <th style="width:10%;">Volume cc</th>
                    <th style="width:8%;">Weight kg</th>
                    <th style="width:4%;">NO.</th>
                    <th style="width:5%;">GRAV.</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($rows as $r): ?>
                <tr>
                    <td class="left"><?= h($r['name']) ?></td>
                    <td><?= h($r['code_no']) ?></td>
                    <td><?= h($r['compd']) ?></td>
                    <td><?= number_format((float)$r['width_mm'], 1, '.', '') ?></td>
                    <td><?= number_format((float)$r['length'], 0, '.', '') ?></td>
                    <td><?= number_format((float)$r['sec_area_cm2'], 3, '.', '') ?></td>
                    <td><?= number_format((float)$r['volume_cc'], 3, '.', '') ?></td>
                    <td><?= number_format((float)$r['weight_kg'], 3, '.', '') ?></td>
                    <td><?= (int)$r['no'] ?></td>
                    <td><?= number_format((float)$r['grav'], 3, '.', '') ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <div class="tread-contour-box">
            <div class="tread-top-tags">
                <div><strong>DIE No. :</strong> &nbsp;<?= h($data['meta']['die_no']) ?></div>
                <div class="mk-letter-pair">
                    <span class="tag-red"><?= $leftTag ?></span>
                    <span class="tag-red"><?= $rightTag ?></span>
                </div>
            </div>
            <div class="tread-contour-svg"><?= $svgSheet ?></div>
            <?php if ($showBaseFoot || $showUtFoot): ?>
            <div class="tread-footer-line">
                <?php if ($showBaseFoot): ?>
                    <div><strong>Base Tread</strong> &nbsp;<?= h($baseGaTxt) ?> GA X <?= h($baseWTxt) ?> W</div>
                <?php endif; ?>
                <?php if ($showUtFoot): ?>
                    <div><strong>Under Tread</strong> &nbsp;<?= h($utGaTxt) ?> GA X <?= h($utWTxt) ?> W</div>
                <?php endif; ?>
            </div>
            <?php endif; ?>
        </div>

        <div class="marking-print-wrap">
            <?= $svgMarkingPrint ?>
        </div>
    </div>
    <?php
    return (string)ob_get_clean();
}

$defaultState = getDefaultState();
$data = $defaultState;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ajax_action'])) {
    $ajaxAction = (string)$_POST['ajax_action'];
    if (isset($_POST['payload_json'])) {
        $decoded = json_decode((string)$_POST['payload_json'], true);
        if (is_array($decoded)) $data = normalizePayload($decoded, $defaultState);
    }

    if ($ajaxAction === 'live_preview') {
        $res = TreadEngine::calculate($data);
        $summaryRows = [];
        foreach ($res['table_rows'] as $row) {
            $summaryRows[] = [
                'name'         => $row['name'],
                'width_mm'     => number_format((float)$row['width_mm'], 1, '.', ''),
                'sec_area_cm2' => number_format((float)$row['sec_area_cm2'], 3, '.', ''),
                'volume_cc'    => number_format((float)$row['volume_cc'], 3, '.', ''),
                'weight_kg'    => number_format((float)$row['weight_kg'], 3, '.', ''),
            ];
        }
        jsonResponse([
            'ok'               => true,
            'errors'           => $res['errors'],
            'warnings'         => $res['warnings'] ?? [],
            'antenna_mode'     => $res['antenna_mode'],
            'total_width'      => number_format((float)$res['total_width'], 1, '.', ''),
            'crown_width'      => number_format((float)$res['crown_width'], 1, '.', ''),
            'ut_width'         => number_format((float)$res['ut_width'], 1, '.', ''),
            'base_width'       => number_format((float)$res['base_width'], 1, '.', ''),
            'total_area_cm2'   => number_format((float)$res['total_area_cm2'], 3, '.', ''),
            'antenna_area_cm2' => number_format((float)$res['antenna_area_cm2'], 3, '.', ''),
            'svg_preview'      => TreadSvgRenderer::renderPreviewChart($res),
            'svg_marking'      => TreadSvgRenderer::renderMarkingBlock($res, false),
            'marking_info'     => $res['marking'],
            'summary_rows'     => $summaryRows,
        ]);
    }

    if ($ajaxAction === 'generate_tread') {
        $res             = TreadEngine::calculate($data);
        $svgSheet        = TreadSvgRenderer::renderSpecSheet($res);
        $svgMarkingPrint = TreadSvgRenderer::renderMarkingBlock($res, true);
        jsonResponse([
            'ok'           => true,
            'errors'       => $res['errors'],
            'sheet_html'   => renderTreadSheetHtml($data, $res, $svgSheet, $svgMarkingPrint),
            'generated_at' => date('H:i:s'),
        ]);
    }
    jsonResponse(['ok' => false, 'message' => 'Aksi AJAX tidak dikenali.'], 400);
}

$result          = TreadEngine::calculate($data);
$svgSheet        = TreadSvgRenderer::renderSpecSheet($result);
$svgPreview      = TreadSvgRenderer::renderPreviewChart($result);
$svgMarkingPrev  = TreadSvgRenderer::renderMarkingBlock($result, false);
$svgMarkingPrint = TreadSvgRenderer::renderMarkingBlock($result, true);
$sheetHtml       = renderTreadSheetHtml($data, $result, $svgSheet, $svgMarkingPrint);
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Tread Contour Spec Generator — CAP GA + Auto WT + Marking 1:1 mm</title>
<style>
    :root { --header-h: 112px; }
    * { box-sizing: border-box; }
    body { margin: 0; font-family: 'Segoe UI', Arial, sans-serif; background: #f1f5f9; color: #0f172a; font-size: 12.5px; }
    .container { max-width: 100%; margin: 0 auto; padding: 0 12px 32px; }

    .sticky-header-wrap { position: sticky; top: 0; z-index: 100; background: #f1f5f9; padding: 8px 0; }
    .header-card { background: #fff; border: 1.5px solid #94a3b8; border-radius: 8px; padding: 8px 12px 9px; box-shadow: 0 2px 6px rgba(15,23,42,0.08); }
    .header-top-row { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 8px; border-bottom: 1px solid #e2e8f0; padding-bottom: 7px; margin-bottom: 7px; }
    .header-brand, .header-actions, .meta-inputs { display: flex; align-items: center; flex-wrap: wrap; gap: 7px; }
    .header-brand h2 { margin: 0; font-size: 14.5px; }
    .action-divider { width: 1px; height: 20px; background: #cbd5e1; margin: 0 2px; }
    .meta-inputs { align-items: flex-end; gap: 10px; }
    .meta-field { width: 165px; }

    label { display: block; font-size: 10.5px; font-weight: 700; color: #475569; margin-bottom: 2px; white-space: nowrap; }
    input, select { width: 100%; padding: 3px 6px; border: 1px solid #cbd5e1; border-radius: 4px; font-size: 12px; height: 26px; background: #fff; color: #0f172a; }
    input:focus, select:focus { outline: none; border-color: #2563eb; box-shadow: 0 0 0 2px rgba(37,99,235,0.16); }
    input[readonly] { background: #f1f5f9; color: #475569; }
    input:disabled, select:disabled { background: #f8fafc; color: #94a3b8; cursor: not-allowed; }
    input[type="number"]::-webkit-outer-spin-button, input[type="number"]::-webkit-inner-spin-button { -webkit-appearance: none; margin: 0; }
    input[type="number"] { -moz-appearance: textfield; appearance: textfield; }

    .section-card { background: #fff; border: 1.5px solid #94a3b8; border-radius: 8px; margin-bottom: 12px; box-shadow: 0 1px 3px rgba(0,0,0,.05); overflow: hidden; }
    .section-head { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 8px; padding: 7px 12px; background: #f8fafc; border-bottom: 1px solid #cbd5e1; }
    .section-title-group, .section-actions { display: flex; align-items: center; flex-wrap: wrap; gap: 8px; }
    .section-head h3 { margin: 0; font-size: 13.5px; }
    .section-body { padding: 10px 12px; }

    .pill-info { font-size: 11px; font-weight: 600; padding: 2px 8px; border-radius: 999px; background: #eff6ff; border: 1px solid #bfdbfe; color: #1d4ed8; }
    .hint { font-size: 11px; color: #64748b; font-weight: normal; }

    .mode-switch, .preset-bar { display: inline-flex; background: #e2e8f0; padding: 2px; border-radius: 6px; gap: 3px; }
    .mode-btn, .preset-btn { padding: 4px 10px; border: none; border-radius: 4px; font-size: 11.5px; font-weight: 600; cursor: pointer; background: transparent; color: #334155; }
    .mode-btn:not(.active):hover, .preset-btn:not(.active):hover { background: rgba(255,255,255,0.75); color: #0f172a; }
    .mode-btn.active { background: #0f172a; color: #fff; }
    .mode-btn.active.asym-mode, .preset-btn.active { background: #2563eb; color: #fff; }

    .layer-bar { display: flex; flex-wrap: wrap; gap: 8px; align-items: center; padding: 7px 10px; background: #f8fafc; border: 1px solid #cbd5e1; border-radius: 6px; margin-bottom: 10px; }
    .layer-chip { display: inline-flex; align-items: center; gap: 6px; background: #fff; border: 1px solid #cbd5e1; border-radius: 5px; padding: 3px 8px; font-size: 11.5px; flex-wrap: wrap; }
    .layer-chip.wt-chip { border-left: 3.5px solid #059669; }
    .layer-chip.ant-chip { border-left: 3.5px solid #db2777; }
    .layer-chip.ut-chip { border-left: 3.5px solid #d97706; }
    .layer-chip.base-chip { border-left: 3.5px solid #7c3aed; }
    .layer-chip input[type="number"] { width: 50px; height: 22px; text-align: center; font-weight: 700; }
    .layer-chip select { width: auto; height: 22px; font-size: 11.5px; padding: 1px 4px; }

    .tbl-scroll, .h-tbl-wrap { width: 100%; overflow-x: auto; }
    table.form-tbl { width: 100%; border-collapse: collapse; font-size: 0.82rem; }
    table.form-tbl th, table.form-tbl td { border: 1px solid #cbd5e1; padding: 3px 5px; text-align: left; }
    table.form-tbl th { background: #f8fafc; font-size: 11px; color: #334155; white-space: nowrap; padding: 5px 6px; }
    table.form-tbl input { height: 24px; padding: 2px 5px; font-size: 12px; }
    .right { text-align: right !important; }

    table.h-matrix { width: max-content; border-collapse: separate; border-spacing: 0; font-size: 12px; }
    table.h-matrix th, table.h-matrix td { border-right: 1px solid #cbd5e1; border-bottom: 1px solid #cbd5e1; padding: 3px 4px; text-align: center; background: #fff; }
    table.h-matrix thead th { border-top: 1px solid #cbd5e1; background: #f8fafc; color: #334155; font-size: 11px; font-weight: 700; white-space: nowrap; min-width: 64px; }
    table.h-matrix tr th:first-child, table.h-matrix tr td:first-child { border-left: 1px solid #cbd5e1; }
    table.h-matrix .row-lbl { position: sticky; left: 0; z-index: 3; background: #f8fafc; text-align: left; font-weight: 700; color: #334155; min-width: 122px; padding: 4px 8px; white-space: nowrap; box-shadow: 2px 0 3px -1px rgba(15,23,42,0.08); }
    table.h-matrix thead th.row-lbl { z-index: 4; background: #f1f5f9; }
    table.h-matrix input.num-sm { width: 54px; height: 24px; padding: 2px 4px; font-size: 12px; text-align: center; border: 1px solid #cbd5e1; border-radius: 3px; }
    table.h-matrix td.static-zero { background: #f1f5f9; color: #64748b; font-weight: 700; }
    table.h-matrix td.auto-cell { background: #eff6ff; color: #1d4ed8; font-size: 11.5px; font-weight: 700; }
    table.h-matrix td.wt-tip-cell { background: #f0fdf4; color: #15803d; font-size: 11.5px; font-weight: 700; }
    table.h-matrix td.wt-mid-empty { background: #f0fdf4; color: #94a3b8; font-size: 11.5px; }
    table.h-matrix td.wt-mid-auto { background: #f0fdf4; color: #64748b; font-size: 11px; font-style: italic; }
    table.h-matrix td.cum-cell { background: #f1f5f9; color: #475569; font-weight: 700; font-size: 11.5px; }
    table.h-matrix th.col-wt, table.h-matrix td.col-wt { background: #f0fdf4 !important; }
    table.h-matrix th.col-sh { background: #dcfce7 !important; color: #166534; }
    .th-col-wrap { position: relative; display: flex; align-items: center; justify-content: center; width: 100%; min-height: 18px; }
    .btn-del-xs { position: absolute; right: 0; top: 50%; transform: translateY(-50%); display: inline-flex; align-items: center; justify-content: center; width: 16px; height: 16px; padding: 0; border: none; border-radius: 3px; background: #fee2e2; color: #dc2626; font-size: 11px; font-weight: 700; cursor: pointer; opacity: 0; pointer-events: none; transition: opacity 0.15s ease; }
    table.h-matrix thead th:hover .btn-del-xs { opacity: 1; pointer-events: auto; }
    .btn-del-xs:hover { background: #dc2626; color: #fff; }

    .mk-panel-wrap { margin-top: 10px; }
    .sub-box { border: 1px solid #cbd5e1; border-left: 4px solid #dc2626; border-radius: 6px; padding: 8px 10px; background: #fcfcfd; }
    .sub-box-head { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; margin-bottom: 7px; gap: 8px; }
    .mk-top-fields { display: grid; grid-template-columns: repeat(2, minmax(220px, 320px)); gap: 10px; margin-bottom: 8px; }
    .mk-slot-grid { display: grid; grid-template-columns: repeat(3, minmax(180px, 260px)); gap: 8px; }
    .mk-slot-card { background: #fff; border: 1px solid #cbd5e1; border-radius: 5px; padding: 6px; }
    .mk-slot-head { display: flex; justify-content: space-between; align-items: center; margin-bottom: 4px; font-size: 11px; font-weight: 700; color: #0f172a; }
    .mk-slot-cum { font-size: 10px; color: #64748b; font-weight: 600; }
    .mk-slot-inputs { display: grid; grid-template-columns: 64px 1fr; gap: 5px; }
    .sub-disabled { opacity: 0.45; pointer-events: none; }

    .btn { padding: 5px 11px; border: none; border-radius: 5px; font-size: 12px; font-weight: 600; cursor: pointer; display: inline-block; line-height: 1.3; }
    .btn:disabled { opacity: 0.55; cursor: not-allowed; }
    .btn-sm { padding: 4px 9px; font-size: 11.5px; }
    .btn-eq { min-width: 96px; text-align: center; }
    .btn-primary { background: #2563eb; color: #fff; }
    .btn-primary:hover:not(:disabled) { background: #1d4ed8; }
    .btn-success { background: #059669; color: #fff; }
    .btn-success:hover:not(:disabled) { background: #047857; }
    .btn-dark { background: #334155; color: #fff; }
    .btn-dark:hover:not(:disabled) { background: #0f172a; }
    .btn-outline { background: #fff; border: 1px solid #94a3b8; color: #1e293b; }
    .btn-outline:hover:not(:disabled) { background: #e2e8f0; border-color: #475569; }
    .btn-cancel { background: #fff; border: 1px solid #fca5a5; color: #b91c1c; }
    .btn-cancel:hover:not(:disabled) { background: #fee2e2; border-color: #dc2626; }
    .chk-inline { display: inline-flex; align-items: center; gap: 5px; margin: 0; cursor: pointer; font-size: 12px; font-weight: 700; color: #0f172a; user-select: none; }
    .chk-inline input { width: auto; height: auto; margin: 0; }

    .live-metrics { display: flex; flex-wrap: wrap; gap: 6px; align-items: center; }
    .metric-pill { background: #fff; border: 1px solid #cbd5e1; border-radius: 5px; padding: 2px 9px; font-size: 11.5px; }
    .status-badge { display: inline-flex; align-items: center; gap: 6px; padding: 2px 8px; border-radius: 999px; font-size: 11px; font-weight: 600; border: 1px solid #cbd5e1; background: #fff; }
    .status-dot { width: 7px; height: 7px; border-radius: 50%; background: #10b981; }
    .status-badge.syncing .status-dot { background: #f59e0b; }
    .status-badge.has-error .status-dot { background: #ef4444; }

    .preview-grid { display: grid; grid-template-columns: minmax(0, 1fr) 365px; gap: 10px; align-items: start; }
    .live-svg-wrap { border: 1px solid #e2e8f0; border-radius: 6px; padding: 6px; background: #fff; transition: opacity 0.15s ease; overflow-x: auto; }
    .live-svg-wrap.stale { opacity: 0.45; }
    .preview-summary-box { border: 1px solid #cbd5e1; border-radius: 6px; overflow-x: auto; background: #fff; }
    .preview-summary-box table.form-tbl { border: none; }
    .preview-summary-box table.form-tbl th { border-top: none; font-size: 10.5px; }
    .preview-summary-box table.form-tbl td { padding: 5px 6px; font-size: 11.5px; white-space: nowrap; }
    .alert-err { background: #fef2f2; border: 1px solid #ef4444; color: #991b1b; padding: 8px 10px; border-radius: 6px; font-size: 11.5px; margin-bottom: 10px; }
    .alert-warn { background: #fffbeb; border: 1px solid #f59e0b; color: #92400e; padding: 6px 10px; border-radius: 6px; font-size: 11.5px; margin-bottom: 8px; }

    /* LEMBAR CETAK A4 PORTRAIT */
    .t107-section { width: 100%; scroll-margin-top: calc(var(--header-h) + 8px); }
    .t107-heading { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 8px; margin-bottom: 8px; }
    .t107-heading h2 { margin: 0; font-size: 14.5px; }
    .sheet-wrapper { width: 100%; background: #fff; padding: 14px; border: 1.5px solid #94a3b8; border-radius: 8px; overflow-x: auto; }
    .spec-sheet { width: 190mm; margin: 0 auto; border: 1.5px solid #111; font-family: Arial, Helvetica, sans-serif; color: #111; background: #fff; }
    .spec-table { width: 100%; border-collapse: collapse; font-size: 11px; }
    .spec-table th, .spec-table td { border: 1px solid #111; padding: 3px 4px; text-align: center; height: 22px; }
    .spec-table td.left { text-align: left; padding-left: 6px; }
    .spec-table th { font-weight: bold; background: #f8fafc; }
    .tread-contour-box { border-top: 1.5px solid #111; padding: 6px 8px 6px; }
    .tread-top-tags { display: flex; justify-content: space-between; align-items: center; font-size: 11.5px; margin-bottom: 2px; }
    .mk-letter-pair { display: flex; gap: 110px; padding-right: 45px; font-weight: bold; letter-spacing: 0.6px; }
    .tag-red { color: #b91c1c; }
    .tread-contour-svg { width: 100%; }
    .tread-footer-line { display: flex; justify-content: flex-end; align-items: center; flex-wrap: wrap; gap: 14px; font-size: 11px; padding: 2px 10px 0 42px; }
    .marking-print-wrap { border-top: 1px solid #111; display: flex; justify-content: center; padding: 2px 0 4px; }

    .toast-box { position: fixed; right: 16px; bottom: 16px; z-index: 400; padding: 9px 14px; border-radius: 6px; font-size: 12.5px; font-weight: 600; color: #fff; background: #0f172a; opacity: 0; transform: translateY(10px); pointer-events: none; transition: opacity 0.18s ease, transform 0.18s ease; }
    .toast-box.show { opacity: 1; transform: translateY(0); }
    .toast-box.success { background: #059669; }
    .toast-box.error { background: #dc2626; }

    @media (max-width: 1000px) { .sticky-header-wrap { position: static; } .preview-grid { grid-template-columns: 1fr; } .mk-top-fields, .mk-slot-grid { grid-template-columns: 1fr; } }
    @media print {
        body { background: #fff; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
        .no-print { display: none !important; }
        .container { max-width: 100%; margin: 0; padding: 0; }
        .sheet-wrapper { border: none; padding: 0; border-radius: 0; overflow: visible; }
        .spec-sheet { width: 190mm; margin: 0 auto; }
        @page { size: A4 portrait; margin: 10mm; }
    }
</style>
</head>
<body>
<div class="container">

<form id="mainForm" class="no-print" novalidate onsubmit="event.preventDefault(); generateTread(true);">

    <!-- 1. STICKY HEADER -->
    <div id="appStickyHeader" class="sticky-header-wrap">
        <div class="header-card">
            <div class="header-top-row">
                <div class="header-brand">
                    <h2>1. Tread Contour</h2>
                    <div class="mode-switch">
                        <button type="button" id="btnModeSym" class="mode-btn" onclick="setTreadType('symmetric')">Simetris</button>
                        <button type="button" id="btnModeAsym" class="mode-btn asym-mode" onclick="setTreadType('asymmetric')">Asimetris</button>
                    </div>
                </div>
                <div class="header-actions">
                    <button type="button" class="btn btn-outline btn-sm" onclick="exportJSON()">Simpan JSON</button>
                    <label class="btn btn-outline btn-sm" style="margin:0;cursor:pointer;">
                        Muat JSON <input type="file" accept=".json" onchange="importJSON(event)" style="display:none;">
                    </label>
                    <span class="action-divider"></span>
                    <button type="button" class="btn btn-cancel btn-sm btn-eq" onclick="resetForm()">Reset</button>
                    <button type="button" id="btnGenerateTread" class="btn btn-primary btn-sm btn-eq" onclick="generateTread(true)">Generate</button>
                    <button type="button" class="btn btn-dark btn-sm btn-eq" onclick="window.print()">Print</button>
                </div>
            </div>
            <div class="meta-inputs">
                <div class="meta-field"><label>DIE NO.</label><input id="m_die_no" placeholder="TTA3328-2" oninput="syncMeta()"></div>
                <div class="meta-field"><label>CODE NO.</label><input id="m_code_no" placeholder="TXE055" oninput="syncHeaderCodeNo()"></div>
                <div class="meta-field">
                    <label>CAP TREAD EXTRUDER</label>
                    <select id="m_cap_extruder" onchange="onExtruderChange()">
                        <option value="200">Cap Tread Ø 200</option>
                        <option value="150">Cap Tread Ø 150</option>
                    </select>
                </div>
            </div>
        </div>
    </div>

    <!-- 2. DAFTAR COMPOUND & KONFIGURASI LAPISAN -->
    <div class="section-card">
        <div class="section-head">
            <div class="section-title-group">
                <h3>2. Daftar Compd &amp; Lapisan Tread</h3>
                <span id="compCountBadge" class="pill-info">3 Compd</span>
            </div>
            <div class="section-actions">
                <div class="preset-bar">
                    <button type="button" class="preset-btn" data-sp="3" onclick="applyCompScheme('3')">3 Compd</button>
                    <button type="button" class="preset-btn" data-sp="4a" onclick="applyCompScheme('4a')">4 Compd (+Antena)</button>
                    <button type="button" class="preset-btn" data-sp="4b" onclick="applyCompScheme('4b')">4 Compd (+Base)</button>
                    <button type="button" class="preset-btn" data-sp="5" onclick="applyCompScheme('5')">5 Compd</button>
                </div>
            </div>
        </div>
        <div class="section-body">
            <div class="layer-bar">
                <div class="layer-chip ut-chip">
                    <label class="chk-inline"><input type="checkbox" id="ut_enabled" onchange="syncLayerToggles()"> Under Tread</label>
                    <span class="hint">GA:</span>
                    <input type="number" step="any" min="0" id="ut_ga" oninput="onLayerNumChange()">
                </div>
                <div class="layer-chip base-chip">
                    <label class="chk-inline"><input type="checkbox" id="base_enabled" onchange="syncLayerToggles()"> Base Tread</label>
                    <span class="hint">GA:</span>
                    <input type="number" step="any" min="0" id="base_ga" oninput="onLayerNumChange()">
                </div>
                <div class="layer-chip wt-chip">
                    <label class="chk-inline"><input type="checkbox" id="wt_enabled" onchange="syncLayerToggles()"> Wing Tip (WT)</label>
                    <span class="hint">Crown Stop:</span>
                    <input type="number" step="1" min="0" id="crown_stop" oninput="onCrownStopChange()">
                    <span class="hint" id="wtBotRLabel">Width :</span>
                    <input type="number" step="any" min="0" id="wt_bottom_r" oninput="onLayerNumChange()">
                    <span id="wtBotLWrap" style="display:none;align-items:center;gap:5px;">
                        <span class="hint">Width L:</span>
                        <input type="number" step="any" min="0" id="wt_bottom_l" oninput="onLayerNumChange()">
                    </span>
                    <span class="hint">GA :</span>
                    <input type="number" step="any" min="0" id="wt_tip_ga" title="Ketebalan ujung terluar Wing Tip (umumnya 0.5 mm)" oninput="onLayerNumChange()">
                    <label id="wingSameWrap" class="chk-inline" style="display:none;font-size:11px;font-weight:600;color:#475569;">
                        <input type="checkbox" id="wing_same" onchange="onWingSameChange()"> L/R
                    </label>
                </div>
                <div class="layer-chip ant-chip">
                    <label class="chk-inline"><input type="checkbox" id="ant_enabled" onchange="syncAntennaUI()"> Antena</label>
                    <select id="ant_mode" onchange="onAntennaModeChange()">
                        <option value="merge_ut">Gabung UT</option>
                        <option value="standalone">Compd Terpisah</option>
                    </select>
                    <span class="hint" title="CL ke garis terdekat (+ Kanan, − Kiri, 0 Tengah)">Jarak CL:</span>
                    <input type="number" step="any" id="ant_offset_cl" title="Jarak dari CL ke garis terdekat antena (+ Kanan, − Kiri, 0 Tengah)" oninput="syncAntennaValues()">
                    <span class="hint">Width:</span>
                    <input type="number" step="any" min="0.1" id="ant_width" title="Lebar antena (mm)" oninput="syncAntennaValues()">
                    <span id="antAreaWrap" style="display:inline-flex;align-items:center;gap:5px;">
                        <span class="hint">Luas:</span>
                        <select id="ant_area_mode" title="Rumus luas antena (khusus mode Gabung UT)" onchange="syncAntennaValues()">
                            <option value="tot_ga">W × TOT GA</option>
                            <option value="cap_ga">W × CAP GA</option>
                        </select>
                    </span>
                </div>
            </div>

            <div class="tbl-scroll">
                <table class="form-tbl" style="width:auto;">
                    <thead>
                        <tr>
                            <th style="width:165px;">KOMPONEN</th>
                            <th style="width:115px;">CODE NO.</th>
                            <th style="width:130px;">COMP'D</th>
                            <th style="width:105px;">LENGTH (mm)</th>
                            <th style="width:65px;">NO.</th>
                            <th style="width:95px;">GRAV.</th>
                        </tr>
                    </thead>
                    <tbody id="compTableBody"></tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- 3. PROFIL LEBAR TOTAL, CAP GA & MARKING -->
    <div class="section-card">
        <div class="section-head">
            <div class="section-title-group">
                <h3>3. Profil Lebar Total, CAP GA &amp; Marking</h3>
                <span id="contourModeHint" class="pill-info">Input Penuh</span>
                <span id="wtZoneSummary" class="hint"></span>
            </div>
            <div class="section-actions">
                <button type="button" id="btnMirrorFull" class="btn btn-outline btn-sm" style="display:none;" onclick="mirrorLeftToRight()">Mirror Kiri → Kanan</button>
                <button type="button" class="btn btn-success btn-sm" onclick="addOuterSegment()">+ Segmen</button>
            </div>
        </div>
        <div class="section-body">
            <div id="outerTableWrap" class="h-tbl-wrap">
                <table class="h-matrix" id="outerTable"></table>
            </div>

            <div class="mk-panel-wrap">
                <!-- PANEL LABEL MARKING -->
                <div class="sub-box">
                    <div class="sub-box-head">
                        <label class="chk-inline">
                            <input type="checkbox" id="mk_enabled" onchange="syncMarkingUI()">
                            Label Marking Horizontal (Maks. 3 Slot)
                        </label>
                        <span class="hint">M1 dari CL → M2 dari M1 → M3 dari M2 (tebal 2 mm ±1 mm)</span>
                    </div>
                    <div id="mkFields">
                        <div class="mk-top-fields">
                            <div>
                                <label>Posisi Sisi Marking &amp; Penggaris</label>
                                <select id="mk_side" onchange="onMarkingSideChange()">
                                    <option value="right">Kanan CL (Standar: -20 s/d +90 mm)</option>
                                    <option value="left">Kiri CL (Kebalikan: -90 s/d +20 mm)</option>
                                </select>
                            </div>
                            <div>
                                <label>Code Tread Cetak (opsional)</label>
                                <input id="mk_big_code" placeholder="Otomatis ikut CODE NO." oninput="syncMarkingValues()">
                            </div>
                        </div>
                        <div class="mk-slot-grid" id="mkSlotGrid"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 4A. PRATINJAU KONTUR TREAD (LIVE SYNC 1) -->
    <div class="section-card">
        <div class="section-head">
            <div class="section-title-group">
                <h3>4A. Pratinjau Kontur Tread</h3>
                <div class="live-metrics">
                    <div class="metric-pill">Total W: <strong id="liveTotalWidth"><?= number_format((float)$result['total_width'], 1, '.', '') ?></strong> mm</div>
                    <div class="metric-pill">Crown W: <strong id="liveCrownWidth"><?= number_format((float)$result['crown_width'], 1, '.', '') ?></strong> mm</div>
                    <div class="metric-pill" id="liveBasePill" style="<?= ((float)$result['base_width'] <= 0) ? 'display:none;' : '' ?>">Base W: <strong id="liveBaseWidth"><?= number_format((float)$result['base_width'], 1, '.', '') ?></strong> mm</div>
                    <div class="metric-pill" id="liveUtPill" style="<?= ((float)$result['ut_width'] <= 0) ? 'display:none;' : '' ?>">UT W: <strong id="liveUtWidth"><?= number_format((float)$result['ut_width'], 1, '.', '') ?></strong> mm</div>
                    <div class="metric-pill">Total Area: <strong id="liveTotalArea"><?= number_format((float)$result['total_area_cm2'], 3, '.', '') ?></strong> cm&sup2;</div>
                    <div class="metric-pill" id="liveAntPill" style="<?= ((float)$result['antenna_area_cm2'] <= 0) ? 'display:none;' : '' ?>">
                        Antena: <strong id="liveAntArea"><?= number_format((float)$result['antenna_area_cm2'], 3, '.', '') ?></strong> cm&sup2; <span id="liveAntModeTag" class="hint"></span>
                    </div>
                </div>
            </div>
            <span id="liveStatusBadge" class="status-badge"><span class="status-dot"></span><span id="liveStatusText">Live Sync</span></span>
        </div>
        <div class="section-body">
            <div id="liveErrorBox" class="alert-err" style="<?= empty($result['errors']) ? 'display:none;' : '' ?>">
                <strong>Periksa kembali input Anda:</strong>
                <ul id="liveErrorList" style="margin:4px 0 0;padding-left:18px;">
                    <?php foreach ($result['errors'] as $err): ?><li><?= h($err) ?></li><?php endforeach; ?>
                </ul>
            </div>
            <div id="liveWarnBox" class="alert-warn" style="<?= empty($result['warnings']) ? 'display:none;' : '' ?>">
                <?= h(implode(' ', $result['warnings'] ?? [])) ?>
            </div>

            <div class="preview-grid">
                <div id="livePreviewWrap" class="live-svg-wrap"><div id="livePreviewSvg"><?= $svgPreview ?></div></div>
                <div class="preview-summary-box">
                    <table class="form-tbl">
                        <thead><tr><th>Komponen</th><th class="right">WIDTH</th><th class="right">Area</th><th class="right">Vol</th><th class="right">Wt</th></tr></thead>
                        <tbody id="liveSummaryBody">
                            <?php foreach ($result['table_rows'] as $row): ?>
                            <tr>
                                <td><strong><?= h($row['name']) ?></strong></td>
                                <td class="right"><?= number_format((float)$row['width_mm'], 1, '.', '') ?></td>
                                <td class="right"><?= number_format((float)$row['sec_area_cm2'], 3, '.', '') ?></td>
                                <td class="right"><?= number_format((float)$row['volume_cc'], 3, '.', '') ?></td>
                                <td class="right"><?= number_format((float)$row['weight_kg'], 3, '.', '') ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- 4B. PRATINJAU MARKING HORIZONTAL & PENGGARIS REAL (LIVE SYNC 2) -->
    <div class="section-card">
        <div class="section-head">
            <div class="section-title-group">
                <h3>4B. Pratinjau Marking Horizontal &amp; Penggaris 1:1 mm</h3>
                <span id="liveMkSummaryBadge" class="pill-info">1 Marking — Kanan CL (-20..+90 mm)</span>
            </div>
            <span class="hint">Garis warna 2 mm (±1 mm) + garis tengah hitam tepat pada skala penggaris kanan</span>
        </div>
        <div class="section-body">
            <div id="liveMkWarnBox" class="alert-warn" style="<?= empty($result['marking']['warning']) ? 'display:none;' : '' ?>">
                <?= h($result['marking']['warning'] ?? '') ?>
            </div>
            <div id="liveMarkingWrap" class="live-svg-wrap">
                <div id="liveMarkingSvg"><?= $svgMarkingPrev ?></div>
            </div>
        </div>
    </div>

</form>

<!-- 5. HASIL GENERATE LEMBAR CETAK A4 PORTRAIT -->
<div id="t107OutputSection" class="t107-section">
    <div class="t107-heading no-print">
        <h2>5. Generate Tread (Siap Cetak A4 Portrait — Penggaris Real 1:1 mm)</h2>
        <span class="hint">Dialog Print browser: pilih <strong>Paper: A4 Portrait</strong>, <strong>Scale: 100%</strong>, &amp; centang <strong>Background graphics</strong></span>
    </div>
    <div id="t107OutputContainer" class="sheet-wrapper"><?= $sheetHtml ?></div>
</div>

</div>
<div id="toastBox" class="toast-box no-print"></div>

<script>
const DEFAULT_STATE = <?= json_encode(getDefaultState(), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
const MARKING_COLOR_LIST = <?= json_encode(array_keys(TreadEngine::MARKING_COLORS)) ?>;

let state = JSON.parse(JSON.stringify(DEFAULT_STATE));
let liveTimer = null, liveAbortCtrl = null, toastTimer = null;

function fmtNum(v) { return Number((parseFloat(v) || 0).toFixed(2)); }

function showToast(msg, type = 'info') {
    const box = document.getElementById('toastBox');
    box.textContent = msg;
    box.className = 'toast-box no-print show' + (type === 'success' ? ' success' : (type === 'error' ? ' error' : ''));
    clearTimeout(toastTimer);
    toastTimer = setTimeout(() => box.classList.remove('show'), 2600);
}

function el(tag, attrs = {}, text = null) {
    const n = document.createElement(tag);
    Object.entries(attrs).forEach(([k, v]) => {
        if (k === 'class') n.className = v;
        else if (k === 'style') n.style.cssText = v;
        else if (k.startsWith('on') && typeof v === 'function') n.addEventListener(k.slice(2), v);
        else if (v !== false && v !== null && v !== undefined) n.setAttribute(k, v);
    });
    if (text !== null) n.textContent = text;
    return n;
}

function makeNumInput(val, attrs = {}, onChange = null) {
    const inp = el('input', Object.assign({ type: 'number', step: 'any', class: 'num-sm' }, attrs));
    inp.value = val;
    inp.addEventListener('focus', () => inp.select());
    if (onChange) inp.addEventListener('input', () => onChange(parseFloat(inp.value) || 0));
    return inp;
}

async function postAjax(action, signal = undefined) {
    const fd = new FormData();
    fd.append('ajax_action', action);
    fd.append('payload_json', JSON.stringify(state));
    const resp = await fetch(window.location.href, { method: 'POST', body: fd, signal });
    const data = await resp.json();
    if (!resp.ok || data.ok === false) throw new Error(data.message || ('HTTP ' + resp.status));
    return data;
}

function setLiveStatus(mode, text) {
    const b = document.getElementById('liveStatusBadge');
    b.classList.remove('syncing', 'has-error');
    if (mode === 'syncing') b.classList.add('syncing');
    if (mode === 'error') b.classList.add('has-error');
    document.getElementById('liveStatusText').textContent = text;
}

function scheduleLivePreview(delay = 180) {
    setLiveStatus('syncing', 'Menghitung...');
    clearTimeout(liveTimer);
    liveTimer = setTimeout(fetchLivePreview, delay);
}

async function fetchLivePreview() {
    if (liveAbortCtrl) liveAbortCtrl.abort();
    liveAbortCtrl = new AbortController();
    try {
        const res = await postAjax('live_preview', liveAbortCtrl.signal);
        document.getElementById('liveTotalWidth').textContent = res.total_width;
        document.getElementById('liveCrownWidth').textContent = res.crown_width;
        document.getElementById('liveTotalArea').textContent  = res.total_area_cm2;

        const basePill = document.getElementById('liveBasePill');
        basePill.style.display = parseFloat(res.base_width) > 0 ? 'inline-block' : 'none';
        if (parseFloat(res.base_width) > 0) document.getElementById('liveBaseWidth').textContent = res.base_width;

        const utPill = document.getElementById('liveUtPill');
        utPill.style.display = parseFloat(res.ut_width) > 0 ? 'inline-block' : 'none';
        if (parseFloat(res.ut_width) > 0) document.getElementById('liveUtWidth').textContent = res.ut_width;

        const antPill = document.getElementById('liveAntPill');
        if (parseFloat(res.antenna_area_cm2) > 0) {
            antPill.style.display = 'inline-block';
            document.getElementById('liveAntArea').textContent = res.antenna_area_cm2;
            document.getElementById('liveAntModeTag').textContent = res.antenna_mode === 'standalone' ? '(Compd Terpisah)' : '(Gabung UT)';
        } else {
            antPill.style.display = 'none';
        }

        const errBox = document.getElementById('liveErrorBox');
        const errList = document.getElementById('liveErrorList');
        const svgWrap = document.getElementById('livePreviewWrap');
        if (Array.isArray(res.errors) && res.errors.length > 0) {
            errBox.style.display = 'block';
            errList.innerHTML = '';
            res.errors.forEach(m => errList.appendChild(el('li', {}, m)));
            svgWrap.classList.add('stale');
            setLiveStatus('error', 'Periksa Input');
        } else {
            errBox.style.display = 'none';
            svgWrap.classList.remove('stale');
            if (res.svg_preview) document.getElementById('livePreviewSvg').innerHTML = res.svg_preview;
            setLiveStatus('ok', 'Live Sync');
        }

        const warnBox4A = document.getElementById('liveWarnBox');
        if (Array.isArray(res.warnings) && res.warnings.length > 0) {
            warnBox4A.style.display = 'block';
            warnBox4A.textContent = res.warnings.join(' ');
        } else {
            warnBox4A.style.display = 'none';
        }

        if (res.svg_marking) document.getElementById('liveMarkingSvg').innerHTML = res.svg_marking;
        const mk = res.marking_info || {};
        const mkCnt = (mk.slots || []).length;
        const sideTxt = mk.side === 'left' ? 'Kiri CL (-90..+20 mm)' : 'Kanan CL (-20..+90 mm)';
        document.getElementById('liveMkSummaryBadge').textContent = mk.enabled
            ? `${mkCnt} Marking — ${sideTxt}`
            : 'Marking Nonaktif';

        const warnBox = document.getElementById('liveMkWarnBox');
        if (mk.warning) { warnBox.style.display = 'block'; warnBox.textContent = mk.warning; }
        else { warnBox.style.display = 'none'; }

        const tbody = document.getElementById('liveSummaryBody');
        tbody.innerHTML = '';
        (res.summary_rows || []).forEach(r => {
            const tr = el('tr');
            const td = el('td'); td.appendChild(el('strong', {}, r.name)); tr.appendChild(td);
            tr.appendChild(el('td', { class: 'right' }, r.width_mm));
            tr.appendChild(el('td', { class: 'right' }, r.sec_area_cm2));
            tr.appendChild(el('td', { class: 'right' }, r.volume_cc));
            tr.appendChild(el('td', { class: 'right' }, r.weight_kg));
            tbody.appendChild(tr);
        });
    } catch (err) {
        if (err.name !== 'AbortError') setLiveStatus('error', 'Gagal Sync');
    }
}

async function generateTread(scroll = true) {
    const btn = document.getElementById('btnGenerateTread');
    const old = btn.textContent;
    btn.disabled = true; btn.textContent = 'Generating...';
    try {
        const res = await postAjax('generate_tread');
        document.getElementById('t107OutputContainer').innerHTML = res.sheet_html;
        if (Array.isArray(res.errors) && res.errors.length > 0) {
            await fetchLivePreview();
            showToast('Periksa peringatan input terlebih dahulu.', 'error');
        } else if (scroll) {
            showToast('Lembar Tread & Marking berhasil diperbarui (' + res.generated_at + ').', 'success');
            document.getElementById('t107OutputSection').scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
    } catch (err) {
        showToast('Gagal generate: ' + err.message, 'error');
    } finally {
        btn.disabled = false; btn.textContent = old;
    }
}

function syncMeta() {
    state.meta.die_no       = document.getElementById('m_die_no').value.trim();
    state.meta.code_no      = document.getElementById('m_code_no').value.trim();
    state.meta.cap_extruder = document.getElementById('m_cap_extruder').value;
    scheduleLivePreview();
}

function onExtruderChange() { syncMeta(); renderCompTable(); scheduleLivePreview(50); }

function syncHeaderCodeNo() {
    const code = document.getElementById('m_code_no').value.trim();
    state.meta.code_no = code;
    ['ant', 'base', 'cap', 'ut', 'wt'].forEach(k => { state.compounds[k].code_no = code; });
    document.querySelectorAll('#compTableBody input[data-field="code_no"]').forEach(i => { i.value = code; });
    scheduleLivePreview();
}

function setTreadType(type) {
    const next = (type === 'asymmetric') ? 'asymmetric' : 'symmetric';
    if (state.tread_type === next) return;
    if (state.tread_type === 'symmetric' && next === 'asymmetric') {
        const halfS = [...state.segments], halfG = [...state.cap_gas];
        state.segments = [...halfS.slice().reverse(), ...halfS];
        state.cap_gas  = [...halfG.slice(1).reverse(), ...halfG];
        state.wing_same = 1; state.wt_bottom_l = state.wt_bottom_r;
    } else if (state.tread_type === 'asymmetric' && next === 'symmetric') {
        const mid = Math.floor(state.segments.length / 2);
        if (mid >= 1) { state.segments = state.segments.slice(mid); state.cap_gas = state.cap_gas.slice(mid); }
        state.wing_same = 1;
        showToast('Pindah ke Simetris: sisi kanan dijadikan input setengah penampang.');
    }
    state.tread_type = next;
    renderAll(); scheduleLivePreview(50);
}

function resetForm() {
    if (!confirm('Reset seluruh input ke pengaturan awal?')) return;
    state = JSON.parse(JSON.stringify(DEFAULT_STATE));
    renderAll(); fetchLivePreview(); generateTread(false);
    showToast('Input berhasil di-reset.', 'success');
}

function applyCompScheme(code) {
    const refLen = state.compounds.cap.length || 2000;
    ['ant', 'base', 'ut', 'wt'].forEach(k => { if (!state.compounds[k].length) state.compounds[k].length = refLen; });
    state.ut_enabled = 1; if (state.ut_ga <= 0) state.ut_ga = 1.5;
    state.wt_enabled = 1; if (state.crown_stop < 1) state.crown_stop = 2;

    if (code === '3') { state.base_enabled = 0; if (state.antenna.mode === 'standalone') state.antenna.mode = 'merge_ut'; }
    else if (code === '4a') { state.base_enabled = 0; state.antenna.enabled = 1; state.antenna.mode = 'standalone'; }
    else if (code === '4b') { state.base_enabled = 1; if (state.base_ga <= 0) state.base_ga = 1.5; if (state.antenna.mode === 'standalone') state.antenna.mode = 'merge_ut'; }
    else if (code === '5') { state.base_enabled = 1; if (state.base_ga <= 0) state.base_ga = 1.5; state.antenna.enabled = 1; state.antenna.mode = 'standalone'; }
    renderAll(); scheduleLivePreview(50);
}

function syncLayerToggles() {
    state.ut_enabled   = document.getElementById('ut_enabled').checked ? 1 : 0;
    state.base_enabled = document.getElementById('base_enabled').checked ? 1 : 0;
    state.wt_enabled   = document.getElementById('wt_enabled').checked ? 1 : 0;
    if (state.ut_enabled && state.ut_ga <= 0) state.ut_ga = 1.0;
    if (state.base_enabled && state.base_ga <= 0) state.base_ga = 1.5;
    if (state.wt_enabled && state.crown_stop < 1) state.crown_stop = 2;
    if (!state.ut_enabled && state.antenna.enabled && state.antenna.mode === 'merge_ut') state.antenna.mode = 'standalone';
    renderAll(); scheduleLivePreview(60);
}

function onLayerNumChange() {
    state.ut_ga       = Math.max(0, parseFloat(document.getElementById('ut_ga').value) || 0);
    state.base_ga     = Math.max(0, parseFloat(document.getElementById('base_ga').value) || 0);
    state.wt_bottom_r = Math.max(0, parseFloat(document.getElementById('wt_bottom_r').value) || 0);
    state.wt_bottom_l = state.wing_same ? state.wt_bottom_r : Math.max(0, parseFloat(document.getElementById('wt_bottom_l').value) || 0);
    state.wt_tip_ga   = Math.max(0, parseFloat(document.getElementById('wt_tip_ga').value) || 0);
    updateOuterDerived(); scheduleLivePreview();
}

function onCrownStopChange() { state.crown_stop = Math.max(0, parseInt(document.getElementById('crown_stop').value, 10) || 0); renderOuterTable(); scheduleLivePreview(60); }
function onWingSameChange() { state.wing_same = document.getElementById('wing_same').checked ? 1 : 0; if (state.wing_same) state.wt_bottom_l = state.wt_bottom_r; renderAll(); scheduleLivePreview(60); }

function syncAntennaUI() { state.antenna.enabled = document.getElementById('ant_enabled').checked ? 1 : 0; renderAll(); scheduleLivePreview(60); }
function onAntennaModeChange() { state.antenna.mode = document.getElementById('ant_mode').value; renderAll(); scheduleLivePreview(60); }
function syncAntennaValues() {
    state.antenna.offset_cl = parseFloat(document.getElementById('ant_offset_cl').value) || 0;
    state.antenna.width     = Math.max(0, parseFloat(document.getElementById('ant_width').value) || 0);
    state.antenna.area_mode = document.getElementById('ant_area_mode').value;
    scheduleLivePreview();
}

function syncMarkingUI() {
    state.marking.enabled = document.getElementById('mk_enabled').checked ? 1 : 0;
    renderMarkingControls(); scheduleLivePreview(60);
}

function onMarkingSideChange() {
    state.marking.side = document.getElementById('mk_side').value;
    renderMarkingControls();
    scheduleLivePreview(80);
}

function syncMarkingValues() {
    state.marking.big_code = document.getElementById('mk_big_code').value.trim();
    scheduleLivePreview(80);
}

function renderMarkingControls() {
    const mk = state.marking;
    document.getElementById('mk_enabled').checked = Boolean(mk.enabled);
    document.getElementById('mk_side').value      = mk.side || 'right';
    document.getElementById('mk_big_code').value  = mk.big_code || '';
    document.getElementById('mkFields').classList.toggle('sub-disabled', !mk.enabled);

    const grid = document.getElementById('mkSlotGrid');
    grid.innerHTML = '';
    const refLabels = ['dari CL', 'dari M1', 'dari M2'];

    const updateCumLabels = () => {
        let cum = 0;
        const sign = mk.side === 'left' ? '-' : '+';
        mk.slots.forEach((s, i) => {
            const d = parseFloat(s.distance) || 0;
            const span = document.getElementById('mkCum_' + i);
            if (!span) return;
            if (d > 0) { cum += d; span.textContent = `${sign}${fmtNum(cum)} mm`; }
            else { span.textContent = 'Nonaktif'; }
        });
    };

    mk.slots.forEach((slot, idx) => {
        const card = el('div', { class: 'mk-slot-card' });
        const head = el('div', { class: 'mk-slot-head' });
        head.appendChild(el('span', {}, `Marking ${idx + 1} (${refLabels[idx]})`));
        head.appendChild(el('span', { class: 'mk-slot-cum', id: 'mkCum_' + idx }, ''));
        card.appendChild(head);

        const row = el('div', { class: 'mk-slot-inputs' });
        const inpDist = el('input', { type: 'number', step: 'any', min: '0', placeholder: '0 mm' });
        inpDist.value = slot.distance || '';
        inpDist.addEventListener('focus', () => inpDist.select());
        inpDist.addEventListener('input', () => {
            slot.distance = Math.max(0, parseFloat(inpDist.value) || 0);
            updateCumLabels();
            scheduleLivePreview(100);
        });

        const selCol = el('select');
        MARKING_COLOR_LIST.forEach(c => {
            const opt = el('option', { value: c }, c);
            if (slot.color === c) opt.selected = true;
            selCol.appendChild(opt);
        });
        selCol.addEventListener('change', () => {
            slot.color = selCol.value;
            scheduleLivePreview(60);
        });

        row.appendChild(inpDist);
        row.appendChild(selCol);
        card.appendChild(row);
        grid.appendChild(card);
    });
    updateCumLabels();
}

function getActiveCompDefs() {
    const defs = [];
    if (state.antenna.enabled && state.antenna.mode === 'standalone') defs.push({ key: 'ant', label: 'Antena' });
    if (state.base_enabled) defs.push({ key: 'base', label: 'Base Tread' });
    defs.push({ key: 'cap', label: 'Cap Tread Ø ' + (state.meta.cap_extruder || '200') });
    if (state.ut_enabled) defs.push({ key: 'ut', label: 'Under Tread' });
    if (state.wt_enabled) defs.push({ key: 'wt', label: 'WT (Wing Tip)' });
    return defs;
}

function renderCompTable() {
    const tbody = document.getElementById('compTableBody');
    tbody.innerHTML = '';
    const defs = getActiveCompDefs();
    document.getElementById('compCountBadge').textContent = defs.length + ' Compd';

    const hasAntStand = Boolean(state.antenna.enabled && state.antenna.mode === 'standalone');
    let activeSp = '';
    if (defs.length === 3 && state.ut_enabled && state.wt_enabled && !state.base_enabled && !hasAntStand) activeSp = '3';
    else if (defs.length === 4 && hasAntStand && !state.base_enabled) activeSp = '4a';
    else if (defs.length === 4 && state.base_enabled && !hasAntStand) activeSp = '4b';
    else if (defs.length === 5) activeSp = '5';
    document.querySelectorAll('.preset-btn').forEach(b => b.classList.toggle('active', b.getAttribute('data-sp') === activeSp));

    defs.forEach(d => {
        const c = state.compounds[d.key];
        const tr = el('tr');
        tr.appendChild(el('td', { style: 'font-weight:700;background:#f8fafc;' }, d.label));
        [['code_no','text',true],['compd','text',false],['length','number',false],['no','number',false],['grav','number',false]].forEach(([f, t, ro]) => {
            const td = el('td');
            const inp = el('input', { type: t, step: t === 'number' ? 'any' : null, 'data-field': f, readonly: ro, tabindex: ro ? '-1' : null });
            inp.value = c[f] ?? '';
            inp.addEventListener('input', () => {
                c[f] = t === 'number' ? (parseFloat(inp.value) || 0) : inp.value;
                if (d.key === 'cap' && f === 'length') {
                    ['ant', 'base', 'ut', 'wt'].forEach(k => { state.compounds[k].length = c.length; });
                    document.querySelectorAll('#compTableBody input[data-field="length"]').forEach(x => { if (x !== inp) x.value = c.length; });
                }
                scheduleLivePreview();
            });
            td.appendChild(inp);
            tr.appendChild(td);
        });
        tbody.appendChild(tr);
    });
}

function getShoulderIndices() {
    const isSym = state.tread_type === 'symmetric';
    const nSeg  = state.segments.length;
    const cs    = state.wt_enabled ? Math.max(0, parseInt(state.crown_stop, 10) || 0) : 0;
    return { isSym, nSeg, cs, idxL: (!isSym && cs > 0) ? cs : 0, idxR: (cs > 0) ? (nSeg - cs) : nSeg };
}

function renderOuterTable(focusLast = false) {
    const tbl = document.getElementById('outerTable');
    tbl.innerHTML = '';
    const { isSym, nSeg, cs, idxL, idxR } = getShoulderIndices();

    const thead = el('thead'), trH = el('tr');
    trH.appendChild(el('th', { class: 'row-lbl' }, 'Titik Kontur'));
    state.cap_gas.forEach((_, i) => {
        const isWtPt = cs > 0 && ((!isSym && i < idxL) || i > idxR);
        const isShPt = cs > 0 && (i === idxR || (!isSym && i === idxL));
        const th = el('th', { class: isShPt ? 'col-sh' : (isWtPt ? 'col-wt' : '') });
        const wrap = el('div', { class: 'th-col-wrap' });
        let lbl = '#' + i;
        if (i === 0) lbl = isSym ? '#0 (CL)' : (cs > 0 ? '#0 (WT L)' : '#0 (Kiri)');
        else if (i === nSeg) lbl = '#' + i + (cs > 0 ? ' (WT R)' : ' (Kanan)');
        else if (isShPt) lbl = '#' + i + ' (Bahu)';
        wrap.appendChild(el('span', {}, lbl));
        if (i > 0) {
            wrap.appendChild(el('button', {
                type: 'button', class: 'btn-del-xs', tabindex: '-1', title: 'Hapus segmen #' + i,
                onclick: () => {
                    if (state.cap_gas.length <= 2) return showToast('Minimal 1 segmen (2 titik).', 'error');
                    state.cap_gas.splice(i, 1); state.segments.splice(i - 1, 1);
                    renderOuterTable(); scheduleLivePreview(80);
                }
            }, '×'));
        }
        th.appendChild(wrap); trH.appendChild(th);
    });
    thead.appendChild(trH); tbl.appendChild(thead);

    const tbody = el('tbody');

    const trW = el('tr'); trW.appendChild(el('td', { class: 'row-lbl' }, 'Total Width (mm)'));
    let lastWInp = null;
    state.cap_gas.forEach((_, i) => {
        const isWtSeg = cs > 0 && ((!isSym && i >= 1 && i <= idxL) || (i > idxR));
        if (i === 0) trW.appendChild(el('td', { class: 'static-zero' }, '0'));
        else {
            const td = el('td', { class: isWtSeg ? 'col-wt' : '' });
            const inp = makeNumInput(state.segments[i - 1] ?? 10, { min: '0.1' }, (v) => { state.segments[i - 1] = v; updateOuterDerived(); scheduleLivePreview(); });
            lastWInp = inp; td.appendChild(inp); trW.appendChild(td);
        }
    });
    tbody.appendChild(trW);

    const trCap = el('tr', { id: 'outerCapRow' });
    trCap.appendChild(el('td', { class: 'row-lbl' }, 'Cap Tread GA (mm)'));
    state.cap_gas.forEach((ga, i) => {
        const isTipL  = cs > 0 && !isSym && i === 0;
        const isTipR  = cs > 0 && i === nSeg;
        const isMidWt = cs > 0 && ((!isSym && i > 0 && i < idxL) || (i > idxR && i < nSeg));

        if (isTipL || isTipR) {
            trCap.appendChild(el('td', { class: 'wt-tip-cell', 'data-wt-tip': '1', title: 'Diambil otomatis dari GA WT (Bagian 2)' }, (parseFloat(state.wt_tip_ga) || 0).toFixed(1)));
        } else if (isMidWt) {
            trCap.appendChild(el('td', { class: 'wt-mid-empty', title: 'Otomatis ditarik lurus dari Bahu ke Ujung WT' }, '—'));
        } else {
            const td = el('td');
            td.appendChild(makeNumInput(ga, { min: '0' }, (v) => { state.cap_gas[i] = v; updateOuterDerived(); scheduleLivePreview(); }));
            trCap.appendChild(td);
        }
    });
    tbody.appendChild(trCap);

    const trTot = el('tr', { id: 'outerTotRow' });
    trTot.appendChild(el('td', { class: 'row-lbl' }, 'Total GA'));
    state.cap_gas.forEach(() => trTot.appendChild(el('td', { class: 'auto-cell' }, '0')));
    tbody.appendChild(trTot);

    const trX = el('tr', { id: 'outerCumRow' });
    trX.appendChild(el('td', { class: 'row-lbl' }, 'X Kum. (mm)'));
    state.cap_gas.forEach(() => trX.appendChild(el('td', { class: 'cum-cell' }, '0')));
    tbody.appendChild(trX);

    tbl.appendChild(tbody);
    updateOuterDerived();
    if (focusLast && lastWInp) { const w = document.getElementById('outerTableWrap'); w.scrollLeft = w.scrollWidth; lastWInp.focus(); }
}

function updateOuterDerived() {
    const { isSym, nSeg, cs, idxL, idxR } = getShoulderIndices();
    const lowerGa = (state.ut_enabled ? (parseFloat(state.ut_ga) || 0) : 0) + (state.base_enabled ? (parseFloat(state.base_ga) || 0) : 0);
    const tipGa   = Math.max(0, parseFloat(state.wt_tip_ga) || 0);

    const totCells = document.querySelectorAll('#outerTotRow td:not(.row-lbl)');
    const cumCells = document.querySelectorAll('#outerCumRow .cum-cell');
    document.querySelectorAll('#outerCapRow td[data-wt-tip="1"]').forEach(c => { c.textContent = tipGa.toFixed(1); });

    const xs = [0]; let cum = 0;
    for (let i = 1; i < state.cap_gas.length; i++) { cum += (parseFloat(state.segments[i - 1]) || 0); xs.push(fmtNum(cum)); }

    const validWing = cs > 0 && idxR > idxL && idxR <= nSeg;
    const xShL = validWing ? xs[idxL] : 0;
    const yShL = validWing ? ((parseFloat(state.cap_gas[idxL]) || 0) + lowerGa) : 0;
    const xShR = validWing ? xs[idxR] : xs[xs.length - 1];
    const yShR = validWing ? ((parseFloat(state.cap_gas[idxR]) || 0) + lowerGa) : 0;
    const xEnd = xs[xs.length - 1];

    state.cap_gas.forEach((cg, i) => {
        if (cumCells[i]) cumCells[i].textContent = xs[i];
        const cell = totCells[i];
        if (!cell) return;

        const isTipL  = cs > 0 && !isSym && i === 0;
        const isTipR  = cs > 0 && i === nSeg;
        const isMidL  = cs > 0 && !isSym && i > 0 && i < idxL;
        const isMidR  = cs > 0 && i > idxR && i < nSeg;

        if (isTipL || isTipR) {
            cell.className = 'wt-tip-cell';
            cell.textContent = tipGa.toFixed(1);
            cell.title = 'GA Ujung WT';
        } else if (isMidL) {
            const yInterp = (xShL > 1e-6) ? (tipGa + (xs[i] / xShL) * (yShL - tipGa)) : tipGa;
            cell.className = 'wt-mid-auto';
            cell.textContent = yInterp.toFixed(1);
            cell.title = 'GA otomatis dari garis lurus Bahu Kiri → Ujung WT';
        } else if (isMidR) {
            const span = xEnd - xShR;
            const yInterp = (span > 1e-6) ? (yShR + ((xs[i] - xShR) / span) * (tipGa - yShR)) : tipGa;
            cell.className = 'wt-mid-auto';
            cell.textContent = yInterp.toFixed(1);
            cell.title = 'GA otomatis dari garis lurus Bahu Kanan → Ujung WT';
        } else {
            cell.className = 'auto-cell';
            cell.textContent = ((parseFloat(cg) || 0) + lowerGa).toFixed(1);
            cell.title = 'CAP GA + UT GA + Base GA';
        }
    });

    const sumEl = document.getElementById('wtZoneSummary');
    if (validWing) {
        const wR = fmtNum(xEnd - xShR), wL = isSym ? wR : fmtNum(xShL);
        sumEl.textContent = isSym
            ? `Wing Kanan (${cs} seg = ${wR} mm) | Width WT: ${fmtNum(state.wt_bottom_r)} mm | GA: ${tipGa.toFixed(1)} mm`
            : `Wing Kiri (${cs} seg = ${wL} mm) & Kanan (${cs} seg = ${wR} mm) | GA: ${tipGa.toFixed(1)} mm`;
    } else sumEl.textContent = state.wt_enabled ? 'Atur Crown Stop ≥ 1' : 'Tanpa Wing Tip (WT)';
}

function addOuterSegment() {
    const { idxR } = getShoulderIndices();
    const refCap = parseFloat(state.cap_gas[idxR]) || 5.0;
    state.segments.push(10);
    state.cap_gas.push(0);
    const nextIdxR = getShoulderIndices().idxR;
    if (nextIdxR >= 0 && (!state.cap_gas[nextIdxR] || state.cap_gas[nextIdxR] <= 0)) {
        state.cap_gas[nextIdxR] = refCap;
    }
    renderOuterTable(true);
    scheduleLivePreview(80);
}

function mirrorLeftToRight() {
    const half = Math.floor(state.segments.length / 2);
    if (half < 1) return showToast('Tambahkan minimal 2 segmen untuk mirror.', 'error');
    const leftS = state.segments.slice(0, half), leftG = state.cap_gas.slice(0, half + 1);
    state.segments = [...leftS, ...leftS.slice().reverse()];
    state.cap_gas  = [...leftG, ...leftG.slice(0, -1).reverse()];
    renderOuterTable(); scheduleLivePreview(60);
    showToast('Sisi kiri berhasil dicerminkan ke kanan.', 'success');
}

function renderAll() {
    const isSym = state.tread_type === 'symmetric', antEn = Boolean(state.antenna.enabled), wtEn = Boolean(state.wt_enabled);
    document.getElementById('btnModeSym').classList.toggle('active', isSym);
    document.getElementById('btnModeAsym').classList.toggle('active', !isSym);
    document.getElementById('btnMirrorFull').style.display = isSym ? 'none' : 'inline-block';

    document.getElementById('contourModeHint').textContent = isSym ? 'Input Setengah (CL → Ujung Kanan)' : 'Input Penuh (Ujung Kiri → Ujung Kanan)';
    document.getElementById('m_die_no').value       = state.meta.die_no ?? '';
    document.getElementById('m_code_no').value      = state.meta.code_no ?? '';
    document.getElementById('m_cap_extruder').value = state.meta.cap_extruder ?? '200';

    document.getElementById('ut_enabled').checked   = Boolean(state.ut_enabled);
    document.getElementById('ut_ga').value          = state.ut_ga ?? 1.5;
    document.getElementById('ut_ga').disabled       = !state.ut_enabled;
    document.getElementById('base_enabled').checked = Boolean(state.base_enabled);
    document.getElementById('base_ga').value        = state.base_ga ?? 1.5;
    document.getElementById('base_ga').disabled     = !state.base_enabled;

    document.getElementById('wt_enabled').checked   = wtEn;
    document.getElementById('crown_stop').value     = state.crown_stop ?? 2;
    document.getElementById('crown_stop').disabled  = !wtEn;
    document.getElementById('wt_bottom_r').value    = state.wt_bottom_r ?? 8;
    document.getElementById('wt_bottom_r').disabled = !wtEn;
    document.getElementById('wt_bottom_l').value    = state.wt_bottom_l ?? 8;
    document.getElementById('wt_bottom_l').disabled = !wtEn;
    document.getElementById('wt_tip_ga').value      = state.wt_tip_ga ?? 0.5;
    document.getElementById('wt_tip_ga').disabled   = !wtEn;

    document.getElementById('wingSameWrap').style.display = (!isSym && wtEn) ? 'inline-flex' : 'none';
    document.getElementById('wing_same').checked = Boolean(state.wing_same);
    const showSplitWt = !isSym && wtEn && !state.wing_same;
    document.getElementById('wtBotLWrap').style.display = showSplitWt ? 'inline-flex' : 'none';
    document.getElementById('wtBotRLabel').textContent  = showSplitWt ? 'Width R:' : 'Width :';

    document.getElementById('ant_enabled').checked    = antEn;
    document.getElementById('ant_mode').value         = state.antenna.mode ?? 'merge_ut';
    document.getElementById('ant_mode').disabled      = !antEn;
    document.getElementById('ant_offset_cl').value    = state.antenna.offset_cl ?? 0;
    document.getElementById('ant_offset_cl').disabled = !antEn;
    document.getElementById('ant_width').value        = state.antenna.width ?? 2;
    document.getElementById('ant_width').disabled     = !antEn;
    document.getElementById('ant_area_mode').value    = state.antenna.area_mode ?? 'tot_ga';
    document.getElementById('ant_area_mode').disabled = !antEn;
    document.getElementById('antAreaWrap').style.display = (state.antenna.mode === 'standalone') ? 'none' : 'inline-flex';

    renderCompTable();
    renderOuterTable();
    renderMarkingControls();
}

function exportJSON() {
    syncMeta();
    const blob = new Blob([JSON.stringify(state, null, 2)], { type: 'application/json' });
    const url = URL.createObjectURL(blob);
    const a = document.createElement('a');
    const base = (state.meta.die_no || state.meta.code_no || 'tread-spec').replace(/[^a-zA-Z0-9_-]+/g, '_');
    a.href = url; a.download = base + '.json'; a.click();
    setTimeout(() => URL.revokeObjectURL(url), 1000);
    showToast('File ' + base + '.json berhasil diunduh.', 'success');
}

function importJSON(e) {
    const file = e.target.files[0];
    if (!file) return;
    const reader = new FileReader();
    reader.onload = () => {
        try {
            const parsed = JSON.parse(reader.result);
            const base = JSON.parse(JSON.stringify(DEFAULT_STATE));
            if (!parsed || !Array.isArray(parsed.segments)) throw new Error('Format tidak sesuai');

            const merged = Object.assign(base, parsed);
            if (!Array.isArray(parsed.cap_gas) && Array.isArray(parsed.tot_gas)) {
                const lower = (merged.ut_enabled ? (parseFloat(merged.ut_ga) || 0) : 0) + (merged.base_enabled ? (parseFloat(merged.base_ga) || 0) : 0);
                merged.cap_gas = parsed.tot_gas.map(v => Number(Math.max(0, (parseFloat(v) || 0) - lower).toFixed(2)));
                if (typeof parsed.wt_tip_ga === 'undefined' && parsed.tot_gas.length > 0) {
                    merged.wt_tip_ga = parseFloat(parsed.tot_gas[parsed.tot_gas.length - 1]) || 0.5;
                }
            }
            if (!Array.isArray(merged.cap_gas) || merged.cap_gas.length !== merged.segments.length + 1) {
                throw new Error('Jumlah titik tidak cocok');
            }
            merged.meta      = Object.assign(base.meta, parsed.meta || {});
            merged.antenna   = Object.assign(base.antenna, parsed.antenna || {});
            merged.compounds = Object.assign(base.compounds, parsed.compounds || {});
            merged.marking   = Object.assign(base.marking, parsed.marking || {});
            if (!Array.isArray(merged.marking.slots) || merged.marking.slots.length < 3) {
                merged.marking.slots = base.marking.slots;
            }
            state = merged;
            renderAll(); fetchLivePreview(); generateTread(false);
            showToast('File JSON berhasil dimuat.', 'success');
        } catch (err) {
            showToast('File JSON tidak valid.', 'error');
        } finally { e.target.value = ''; }
    };
    reader.readAsText(file);
}

document.addEventListener('keydown', (e) => {
    if ((e.key === 'ArrowUp' || e.key === 'ArrowDown') && e.target && e.target.tagName === 'INPUT' && e.target.type === 'number') e.preventDefault();
});
document.addEventListener('wheel', () => {
    if (document.activeElement && document.activeElement.type === 'number') document.activeElement.blur();
}, { passive: true });

renderAll();
</script>
</body>
</html>