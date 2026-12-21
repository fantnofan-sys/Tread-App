<?php
declare(strict_types=1);

/**
 * ============================================================================
 * CLASS 1: TreadEngine (CAP GA Input + Auto Lereng WT + 2 Antena + Marking)
 * ============================================================================
 */
class TreadEngine
{
    public const COLORS = [
        'cap'  => ['fill' => '#dbeafe', 'stroke' => '#2563eb'],
        'base' => ['fill' => '#ede9fe', 'stroke' => '#7c3aed'],
        'ut'   => ['fill' => '#fef3c7', 'stroke' => '#d97706'],
        'wt'   => ['fill' => '#dcfce7', 'stroke' => '#059669'],
        'ant'  => ['fill' => '#fce7f3', 'stroke' => '#db2777'],
    ];

    public const MARKING_COLORS = [
        'MERAH'  => ['hex' => '#dc2626', 'text' => '#b91c1c'],
        'ORANGE' => ['hex' => '#f97316', 'text' => '#c2410c'],
        'KUNING' => ['hex' => '#facc15', 'text' => '#a16207'],
        'HIJAU'  => ['hex' => '#16a34a', 'text' => '#15803d'],
        'BIRU'   => ['hex' => '#2563eb', 'text' => '#1d4ed8'],
        'PUTIH'  => ['hex' => '#ffffff', 'text' => '#111111'],
        'HITAM'  => ['hex' => '#111111', 'text' => '#111111'],
        'UNGU'   => ['hex' => '#9333ea', 'text' => '#7e22ce'],
        'PINK'   => ['hex' => '#ec4899', 'text' => '#be185d'],
        'COKLAT' => ['hex' => '#92400e', 'text' => '#78350f'],
    ];

    private static function computeMetrics(float $areaMm2, float $lengthMm, float $grav): array
    {
        $secAreaCm2 = $areaMm2 / 100.0;
        $volumeCc   = $secAreaCm2 * ($lengthMm / 10.0);
        $weightKg   = ($volumeCc * $grav) / 1000.0;

        return [
            'sec_area_cm2' => $secAreaCm2,
            'volume_cc'    => $volumeCc,
            'weight_kg'    => $weightKg,
        ];
    }

    public static function evalCurve(array $pts, float $x): float
    {
        $n = count($pts);
        if ($n === 0) return 0.0;
        if ($x <= $pts[0]['x']) return $pts[0]['y'];
        if ($x >= $pts[$n - 1]['x']) return $pts[$n - 1]['y'];

        for ($i = 0; $i < $n - 1; $i++) {
            $p1 = $pts[$i];
            $p2 = $pts[$i + 1];
            if ($x >= $p1['x'] - 1e-9 && $x <= $p2['x'] + 1e-9) {
                $dx = $p2['x'] - $p1['x'];
                if (abs($dx) < 1e-9) return max($p1['y'], $p2['y']);
                $t = ($x - $p1['x']) / $dx;
                return $p1['y'] + $t * ($p2['y'] - $p1['y']);
            }
        }
        return 0.0;
    }

    public static function integrateUnderCurve(array $pts, float $xStart, float $xEnd): float
    {
        if (count($pts) < 2 || $xEnd <= $xStart + 1e-7) return 0.0;

        $xs = [$xStart, $xEnd];
        foreach ($pts as $p) {
            if ($p['x'] > $xStart + 1e-7 && $p['x'] < $xEnd - 1e-7) $xs[] = $p['x'];
        }
        $xs = array_values(array_unique(array_map(static fn($v): float => round((float)$v, 6), $xs)));
        sort($xs);

        $area = 0.0;
        for ($i = 0; $i < count($xs) - 1; $i++) {
            $a = $xs[$i];
            $b = $xs[$i + 1];
            if ($b - $a < 1e-7) continue;
            $area += 0.5 * (self::evalCurve($pts, $a) + self::evalCurve($pts, $b)) * ($b - $a);
        }
        return $area;
    }

    private static function wingDiagOffsetAtY(float $y, float $ySh, float $innerW): float
    {
        if ($innerW <= 1e-6 || $ySh <= 1e-6 || $y >= $ySh) return 0.0;
        if ($y <= 0.0) return $innerW;
        return round($innerW * ($ySh - $y) / $ySh, 6);
    }

    /**
     * Parsing & kalkulasi posisi berantai Marking (M1 dari CL, M2 dari M1, M3 dari M2).
     */
    public static function resolveMarking(array $input, float $totalWidth): array
    {
        $m       = $input['marking'] ?? [];
        $meta    = $input['meta'] ?? [];
        $enabled = !empty($m['enabled']);
        $side    = (($m['side'] ?? 'right') === 'left') ? 'left' : 'right';
        $bigCode = trim((string)($m['big_code'] ?? ''));
        if ($bigCode === '') $bigCode = trim((string)($meta['code_no'] ?? $meta['die_no'] ?? ''));

        $rawSlots = is_array($m['slots'] ?? null) ? array_slice(array_values($m['slots']), 0, 3) : [];
        $active   = [];
        $cum      = 0.0;

        if ($enabled) {
            foreach ($rawSlots as $idx => $slot) {
                $dist = max(0.0, (float)($slot['distance'] ?? 0.0));
                if ($dist <= 1e-6) continue;
                $colorName = strtoupper(trim((string)($slot['color'] ?? 'MERAH')));
                if ($colorName === 'ORANYE') $colorName = 'ORANGE';
                if (!isset(self::MARKING_COLORS[$colorName])) $colorName = 'MERAH';
                $palette = self::MARKING_COLORS[$colorName];
                $cum = round($cum + $dist, 3);
                $active[] = [
                    'slot_no' => $idx + 1,
                    'dist'    => round($dist, 3),
                    'cum_cl'  => $cum,
                    'color'   => $colorName,
                    'hex'     => $palette['hex'],
                    'text'    => $palette['text'],
                ];
            }
        }

        $warnings = [];
        if ($enabled && $cum > 90.0) {
            $warnings[] = 'Jarak marking terjauh (' . round($cum, 1) . ' mm) melebihi batas skala penggaris 90 mm.';
        }
        $halfW = $totalWidth > 0 ? ($totalWidth / 2.0) : 0.0;
        if ($enabled && $halfW > 0 && $cum > $halfW) {
            $warnings[] = 'Jarak marking terjauh (' . round($cum, 1) . ' mm) melebihi setengah lebar tread (' . round($halfW, 1) . ' mm).';
        }

        return [
            'enabled'  => $enabled,
            'side'     => $side,
            'big_code' => $bigCode,
            'slots'    => $active,
            'max_cum'  => $cum,
            'warning'  => implode(' ', $warnings),
        ];
    }

    public static function calculate(array $input): array
    {
        $errors      = [];
        $warnings    = [];
        $treadType   = (($input['tread_type'] ?? 'symmetric') === 'asymmetric') ? 'asymmetric' : 'symmetric';
        $isSymInput  = ($treadType === 'symmetric');
        $meta        = $input['meta'] ?? [];
        $capExtruder = (($meta['cap_extruder'] ?? '200') === '150') ? '150' : '200';

        $utEnabled   = !empty($input['ut_enabled']);
        $utGa        = $utEnabled ? max(0.0, (float)($input['ut_ga'] ?? 0.0)) : 0.0;
        $baseEnabled = !empty($input['base_enabled']);
        $baseGa      = $baseEnabled ? max(0.0, (float)($input['base_ga'] ?? 0.0)) : 0.0;

        $wtEnabled   = !empty($input['wt_enabled']);
        $crownStop   = $wtEnabled ? max(0, (int)($input['crown_stop'] ?? 2)) : 0;
        $wingSame    = $isSymInput ? true : !empty($input['wing_same']);
        $wtBotWR     = $wtEnabled ? max(0.0, (float)($input['wt_bottom_r'] ?? 0.0)) : 0.0;
        $wtBotWL     = $wtEnabled ? ($wingSame ? $wtBotWR : max(0.0, (float)($input['wt_bottom_l'] ?? 0.0))) : 0.0;
        $wtTipGa     = $wtEnabled ? max(0.0, (float)($input['wt_tip_ga'] ?? 0.5)) : 0.0;

        $inSegs   = array_values(array_map('floatval', $input['segments'] ?? []));
        $inCapGas = array_values(array_map('floatval', $input['cap_gas'] ?? []));
        $nInSegs  = count($inSegs);

        $antIn      = $input['antenna'] ?? [];
        $antEn      = !empty($antIn['enabled']);
        $antMode    = (($antIn['mode'] ?? 'merge_ut') === 'standalone') ? 'standalone' : 'merge_ut';
        $antOffset  = (float)($antIn['offset_cl'] ?? 0.0);
        $antWidth   = max(0.0, (float)($antIn['width'] ?? 0.0));
        $antFormula = (($antIn['area_mode'] ?? 'tot_ga') === 'cap_ga') ? 'cap_ga' : 'tot_ga';

        if ($nInSegs < 1 || count($inCapGas) !== $nInSegs + 1) {
            $errors[] = 'Kontur luar: jumlah titik CAP GA harus tepat (Jumlah Segmen + 1).';
        }
        foreach ($inSegs as $i => $seg) {
            if ($seg <= 0) {
                $errors[] = 'Lebar segmen #' . ($i + 1) . ' harus > 0 mm.';
                break;
            }
        }
        if ($utEnabled && $utGa <= 0) $errors[] = 'Under Tread aktif: ketebalan UT GA harus > 0 mm.';
        if ($baseEnabled && $baseGa <= 0) $errors[] = 'Base Tread aktif: ketebalan Base GA harus > 0 mm.';
        if ($wtEnabled) {
            if ($crownStop < 1) {
                $errors[] = 'Wing Tip aktif: Crown Stop minimal 1 segmen (matikan centang WT jika tanpa Wing Tip).';
            } elseif ($isSymInput && $crownStop >= $nInSegs) {
                $errors[] = "Crown Stop ({$crownStop}) terlalu besar — minimal tersisa 1 segmen Crown.";
            } elseif (!$isSymInput && ($crownStop * 2) >= $nInSegs) {
                $errors[] = "Crown Stop ({$crownStop} kiri + {$crownStop} kanan) terlalu besar untuk {$nInSegs} segmen.";
            }
            if ($wtBotWR <= 0 || (!$isSymInput && !$wingSame && $wtBotWL <= 0)) {
                $errors[] = 'Wing Tip aktif: Width WT harus > 0 mm.';
            }
        }
        if ($antEn) {
            if ($antWidth <= 0) $errors[] = 'Antena aktif: Width antena harus > 0 mm.';
            if ($antMode === 'merge_ut' && (!$utEnabled || $utGa <= 0)) {
                $errors[] = 'Antena mode Gabung UT membutuhkan Under Tread aktif. Gunakan mode Compd Terpisah jika tanpa UT.';
            }
        }

        $emptyReturn = static fn(array $errs, array $warns = []): array => [
            'errors'           => $errs,
            'warnings'         => $warns,
            'tread_type'       => $treadType,
            'is_half_draw'     => ($isSymInput && !$antEn),
            'meta'             => $meta,
            'cap_extruder'     => $capExtruder,
            'ut_enabled'       => $utEnabled,
            'ut_ga'            => $utGa,
            'base_enabled'     => $baseEnabled,
            'base_ga'          => $baseGa,
            'wt_enabled'       => $wtEnabled,
            'crown_stop'       => $crownStop,
            'wt_tip_ga'        => $wtTipGa,
            'antenna_mode'     => $antMode,
            'total_width'      => 0.0,
            'crown_width'      => 0.0,
            'ut_width'         => 0.0,
            'base_width'       => 0.0,
            'cap_width'        => 0.0,
            'total_area_cm2'   => 0.0,
            'antenna_area_cm2' => 0.0,
            'max_gauge'        => 0.0,
            'rows_by_key'      => [],
            'table_rows'       => [],
            'marking'          => self::resolveMarking($input, 0.0),
            'geom'             => null,
        ];

        if (!empty($errors)) return $emptyReturn($errors);

        // Simetris + Non-Antena -> Gambar Half (x2); Simetris + Antena -> Auto-Full
        $isHalfDraw = $isSymInput && !$antEn;
        if ($isSymInput && $antEn) {
            $segs    = array_merge(array_reverse($inSegs), $inSegs);
            $capGas  = array_merge(array_reverse(array_slice($inCapGas, 1)), $inCapGas);
            $wtBotWL = $wtBotWR;
        } else {
            $segs   = $inSegs;
            $capGas = $inCapGas;
        }

        // Bangun daftar koordinat X kumulatif dari lebar segmen total
        $xs = [0.0];
        $cx = 0.0;
        foreach ($segs as $seg) {
            $cx += $seg;
            $xs[] = round($cx, 6);
        }
        $nPts = count($xs);
        $nSeg = count($segs);

        $hasWingR = $wtEnabled && $crownStop > 0;
        $hasWingL = !$isHalfDraw && $wtEnabled && $crownStop > 0;
        $idxShL   = $hasWingL ? $crownStop : 0;
        $idxShR   = $hasWingR ? ($nSeg - $crownStop) : $nSeg;

        $yUtTop   = $utEnabled ? $utGa : 0.0;
        $yBaseTop = $yUtTop + ($baseEnabled ? $baseGa : 0.0);

        // Susun titik Crown dari input CAP GA -> TOTAL GA = CAP GA + UT GA + Base GA
        $crownPtsCap = [];
        $crownPtsTot = [];
        for ($i = $idxShL; $i <= $idxShR; $i++) {
            $cg = (float)$capGas[$i];
            if ($cg < -1e-6) {
                $errors[] = "CAP GA pada titik Crown #{$i} tidak boleh negatif.";
                break;
            }
            $cg = round(max(0.0, $cg), 6);
            $crownPtsCap[] = ['x' => $xs[$i], 'y' => $cg];
            $crownPtsTot[] = ['x' => $xs[$i], 'y' => round($cg + $yBaseTop, 6)];
        }
        if (!empty($errors)) return $emptyReturn($errors);

        $xShL  = $xs[$idxShL];
        $yShL  = $crownPtsTot[0]['y'];
        $xShR  = $xs[$idxShR];
        $yShR  = $crownPtsTot[count($crownPtsTot) - 1]['y'];
        $xTotL = 0.0;
        $xTotR = $xs[$nPts - 1];

        $wingTotalWR = $hasWingR ? round($xTotR - $xShR, 6) : 0.0;
        $wingTotalWL = $hasWingL ? round($xShL - $xTotL, 6) : 0.0;

        if ($hasWingR && $wtBotWR > $wingTotalWR + 1e-4) {
            $errors[] = "Width WT Kanan ({$wtBotWR} mm) melebihi lebar total segmen WT (" . round($wingTotalWR, 2) . " mm).";
        }
        if ($hasWingL && $wtBotWL > $wingTotalWL + 1e-4) {
            $errors[] = "Width WT Kiri ({$wtBotWL} mm) melebihi lebar total segmen WT (" . round($wingTotalWL, 2) . " mm).";
        }
        if (!empty($errors)) return $emptyReturn($errors);

        // Peringatan halus jika Asimetris + opsi L/R aktif tetapi total lebar segmen WT kiri vs kanan beda
        if (!$isSymInput && $hasWingL && $hasWingR && $wingSame && abs($wingTotalWL - $wingTotalWR) > 1e-4) {
            $warnings[] = 'Catatan: Total lebar segmen WT kiri (' . round($wingTotalWL, 2) . ' mm) berbeda dengan kanan (' . round($wingTotalWR, 2) . ' mm) sementara opsi "L/R" aktif.';
        }

        // Susun kurva kontur luar penuh: lereng atas WT otomatis ditarik lurus Bahu <-> GA Ujung WT
        $outerPts = [];
        for ($i = 0; $i < $nPts; $i++) {
            if ($hasWingL && $i < $idxShL) {
                $t = ($wingTotalWL > 1e-6) ? ($xs[$i] / $wingTotalWL) : 0.0;
                $y = round($wtTipGa + $t * ($yShL - $wtTipGa), 6);
                $outerPts[] = ['x' => $xs[$i], 'y' => $y, 'zone' => ($i === 0 ? 'wt_tip' : 'wt_mid')];
            } elseif ($hasWingR && $i > $idxShR) {
                $t = ($wingTotalWR > 1e-6) ? (($xs[$i] - $xShR) / $wingTotalWR) : 1.0;
                $y = round($yShR + $t * ($wtTipGa - $yShR), 6);
                $outerPts[] = ['x' => $xs[$i], 'y' => $y, 'zone' => ($i === $nPts - 1 ? 'wt_tip' : 'wt_mid')];
            } else {
                $y = round(max(0.0, (float)$capGas[$i]) + $yBaseTop, 6);
                $outerPts[] = ['x' => $xs[$i], 'y' => $y, 'zone' => 'crown'];
            }
        }

        $innerWR        = $hasWingR ? max(0.0, round($wingTotalWR - $wtBotWR, 6)) : 0.0;
        $innerWL        = $hasWingL ? max(0.0, round($wingTotalWL - $wtBotWL, 6)) : 0.0;
        $drawCrownWidth = $xShR - $xShL;
        $drawWidth      = $xTotR - $xTotL;
        $xCl            = $isHalfDraw ? 0.0 : round($drawWidth / 2.0, 6);

        $offUtTopR   = $hasWingR ? self::wingDiagOffsetAtY($yUtTop, $yShR, $innerWR) : 0.0;
        $offBaseTopR = $hasWingR ? self::wingDiagOffsetAtY($yBaseTop, $yShR, $innerWR) : 0.0;
        $xUtBotR     = $hasWingR ? round($xShR + $innerWR, 6) : $xShR;
        $xUtTopR     = round($xShR + $offUtTopR, 6);
        $xBaseTopR   = round($xShR + $offBaseTopR, 6);

        $offUtTopL   = $hasWingL ? self::wingDiagOffsetAtY($yUtTop, $yShL, $innerWL) : 0.0;
        $offBaseTopL = $hasWingL ? self::wingDiagOffsetAtY($yBaseTop, $yShL, $innerWL) : 0.0;
        $xUtBotL     = $hasWingL ? round($xShL - $innerWL, 6) : $xShL;
        $xUtTopL     = round($xShL - $offUtTopL, 6);
        $xBaseTopL   = round($xShL - $offBaseTopL, 6);

        $crownCapArea  = self::integrateUnderCurve($crownPtsCap, $xShL, $xShR);
        $crownBaseArea = $baseEnabled ? ($drawCrownWidth * $baseGa) : 0.0;
        $crownUtArea   = $utEnabled ? ($drawCrownWidth * $utGa) : 0.0;

        // Luas luar WT adalah trapesium lurus persis dari Bahu (ySh) ke Ujung (wtTipGa)
        $outerWingAreaR = $hasWingR ? (0.5 * ($yShR + $wtTipGa) * $wingTotalWR) : 0.0;
        $utWingR        = ($hasWingR && $utEnabled) ? (0.5 * ($innerWR + $offUtTopR) * min($yUtTop, $yShR)) : 0.0;
        $baseWingR      = ($hasWingR && $baseEnabled) ? (0.5 * ($offUtTopR + $offBaseTopR) * max(0.0, min($yBaseTop, $yShR) - min($yUtTop, $yShR))) : 0.0;
        $capTailR       = $hasWingR ? (0.5 * $offBaseTopR * max(0.0, $yShR - $yBaseTop)) : 0.0;
        $wtAreaR        = $hasWingR ? max(0.0, $outerWingAreaR - 0.5 * $innerWR * $yShR) : 0.0;
        $wtWidthR       = $hasWingR ? hypot($wingTotalWR, $yShR) : 0.0;

        if ($isHalfDraw) {
            $totalWidth = 2.0 * $xTotR; $crownWidth = 2.0 * $drawCrownWidth;
            $utWidth    = $utEnabled ? (2.0 * $xUtBotR) : 0.0;
            $baseWidth  = $baseEnabled ? (2.0 * $xUtTopR) : 0.0;
            $capWidth   = 2.0 * $xBaseTopR; $wtWidth = $wtWidthR;

            $areaCapMm2  = 2.0 * ($crownCapArea + $capTailR);
            $areaBaseMm2 = $baseEnabled ? (2.0 * ($crownBaseArea + $baseWingR)) : 0.0;
            $areaUtMm2   = $utEnabled ? (2.0 * ($crownUtArea + $utWingR)) : 0.0;
            $areaWtMm2   = 2.0 * $wtAreaR;
        } else {
            $outerWingAreaL = $hasWingL ? (0.5 * ($yShL + $wtTipGa) * $wingTotalWL) : 0.0;
            $utWingL        = ($hasWingL && $utEnabled) ? (0.5 * ($innerWL + $offUtTopL) * min($yUtTop, $yShL)) : 0.0;
            $baseWingL      = ($hasWingL && $baseEnabled) ? (0.5 * ($offUtTopL + $offBaseTopL) * max(0.0, min($yBaseTop, $yShL) - min($yUtTop, $yShL))) : 0.0;
            $capTailL       = $hasWingL ? (0.5 * $offBaseTopL * max(0.0, $yShL - $yBaseTop)) : 0.0;
            $wtAreaL        = $hasWingL ? max(0.0, $outerWingAreaL - 0.5 * $innerWL * $yShL) : 0.0;
            $wtWidthL       = $hasWingL ? hypot($wingTotalWL, $yShL) : 0.0;

            $totalWidth = $drawWidth; $crownWidth = $drawCrownWidth;
            $utWidth    = $utEnabled ? ($xUtBotR - $xUtBotL) : 0.0;
            $baseWidth  = $baseEnabled ? ($xUtTopR - $xUtTopL) : 0.0;
            $capWidth   = $xBaseTopR - $xBaseTopL;

            if ($hasWingL && $hasWingR) $wtWidth = 0.5 * ($wtWidthL + $wtWidthR);
            elseif ($hasWingR) $wtWidth = $wtWidthR;
            elseif ($hasWingL) $wtWidth = $wtWidthL;
            else $wtWidth = 0.0;

            $areaCapMm2  = $crownCapArea + $capTailL + $capTailR;
            $areaBaseMm2 = $baseEnabled ? ($crownBaseArea + $baseWingL + $baseWingR) : 0.0;
            $areaUtMm2   = $utEnabled ? ($crownUtArea + $utWingL + $utWingR) : 0.0;
            $areaWtMm2   = $wtAreaL + $wtAreaR;
        }

        $antGeom    = null;
        $areaAntMm2 = 0.0;
        if ($antEn) {
            if (abs($antOffset) < 1e-6) {
                $ax1 = round($xCl - $antWidth / 2.0, 6);
                $ax2 = round($xCl + $antWidth / 2.0, 6);
            } elseif ($antOffset > 0) {
                $ax1 = round($xCl + $antOffset, 6);
                $ax2 = round($ax1 + $antWidth, 6);
            } else {
                $ax2 = round($xCl + $antOffset, 6);
                $ax1 = round($ax2 - $antWidth, 6);
            }

            if ($ax1 < $xShL - 1e-6 || $ax2 > $xShR + 1e-6) {
                $errors[] = 'Posisi Antena melewati batas Crown (X: ' . round($xShL, 1) . ' – ' . round($xShR, 1) . ' mm).';
                return $emptyReturn($errors, $warnings);
            }

            $antCapCut  = self::integrateUnderCurve($crownPtsCap, $ax1, $ax2);
            $antBaseCut = $baseEnabled ? ($antWidth * $baseGa) : 0.0;
            $antUtCut   = $utEnabled ? ($antWidth * $utGa) : 0.0;
            $antFullCut = $antCapCut + $antBaseCut + $antUtCut;

            if ($antMode === 'standalone') {
                $areaAntMm2  = $antFullCut;
                $areaCapMm2  = max(0.0, $areaCapMm2 - $antCapCut);
                $areaBaseMm2 = max(0.0, $areaBaseMm2 - $antBaseCut);
                $areaUtMm2   = max(0.0, $areaUtMm2 - $antUtCut);
            } else {
                if ($antFormula === 'cap_ga') {
                    $areaAntMm2  = $antCapCut + $antBaseCut;
                    $areaCapMm2  = max(0.0, $areaCapMm2 - $antCapCut);
                    $areaBaseMm2 = max(0.0, $areaBaseMm2 - $antBaseCut);
                    $areaUtMm2  += $areaAntMm2;
                } else {
                    $areaAntMm2  = $antFullCut;
                    $areaBaseMm2 = max(0.0, $areaBaseMm2 - $antBaseCut);
                    $areaCapMm2  = max(0.0, $areaCapMm2 - max(0.0, $antFullCut - $antBaseCut));
                    $areaUtMm2  += $antFullCut;
                }
            }

            $antGeom = [
                'x1' => $ax1, 'x2' => $ax2,
                'y_bot'     => ($antMode === 'standalone') ? 0.0 : $yUtTop,
                'y_top_1'   => self::evalCurve($outerPts, $ax1),
                'y_top_2'   => self::evalCurve($outerPts, $ax2),
                'offset_cl' => $antOffset,
                'width'     => $antWidth,
                'mode'      => $antMode,
            ];
        }

        $headerCode = trim((string)($meta['code_no'] ?? ''));
        $comps      = $input['compounds'] ?? [];
        $buildRow   = static function (string $key, string $name, float $wMm, float $aMm2) use ($comps, $headerCode): array {
            $c    = $comps[$key] ?? [];
            $len  = (float)($c['length'] ?? 0);
            $grav = (float)($c['grav'] ?? 1.0);
            return array_merge([
                'key' => $key, 'name' => $name,
                'code_no'  => $headerCode !== '' ? $headerCode : trim((string)($c['code_no'] ?? '')),
                'compd'    => trim((string)($c['compd'] ?? '')),
                'width_mm' => $wMm, 'length' => $len,
                'no'       => (int)($c['no'] ?? 1), 'grav' => $grav, 'area_mm2' => $aMm2,
            ], self::computeMetrics($aMm2, $len, $grav));
        };

        $rowsByKey = []; $tableRows = [];
        if ($antEn && $antMode === 'standalone' && $areaAntMm2 > 0) {
            $rowsByKey['ant'] = $buildRow('ant', 'Antena', $antWidth, $areaAntMm2); $tableRows[] = $rowsByKey['ant'];
        }
        if ($baseEnabled && $baseGa > 0) {
            $rowsByKey['base'] = $buildRow('base', 'Base Tread', $baseWidth, $areaBaseMm2); $tableRows[] = $rowsByKey['base'];
        }
        $rowsByKey['cap'] = $buildRow('cap', 'Cap Tread Ø ' . $capExtruder, $capWidth, $areaCapMm2); $tableRows[] = $rowsByKey['cap'];
        if ($utEnabled && $utGa > 0) {
            $rowsByKey['ut'] = $buildRow('ut', 'Under Tread', $utWidth, $areaUtMm2); $tableRows[] = $rowsByKey['ut'];
        }
        if ($wtEnabled && ($hasWingR || $hasWingL)) {
            $rowsByKey['wt'] = $buildRow('wt', 'WT', $wtWidth, $areaWtMm2); $tableRows[] = $rowsByKey['wt'];
        }

        $totalAreaMm2 = $areaCapMm2 + $areaBaseMm2 + $areaUtMm2 + $areaWtMm2 + ($antMode === 'standalone' ? $areaAntMm2 : 0.0);
        $maxGauge     = max(array_column($outerPts, 'y') ?: [1.0]);
        $displaySegs  = [];
        for ($i = 0; $i < $nSeg; $i++) {
            $displaySegs[] = ['x1' => $outerPts[$i]['x'], 'x2' => $outerPts[$i + 1]['x'], 'w' => $segs[$i]];
        }

        return [
            'errors'           => $errors,
            'warnings'         => $warnings,
            'tread_type'       => $treadType,
            'is_half_draw'     => $isHalfDraw,
            'meta'             => $meta,
            'cap_extruder'     => $capExtruder,
            'ut_enabled'       => $utEnabled,
            'ut_ga'            => $utGa,
            'base_enabled'     => $baseEnabled,
            'base_ga'          => $baseGa,
            'wt_enabled'       => $wtEnabled,
            'crown_stop'       => $crownStop,
            'wt_tip_ga'        => $wtTipGa,
            'antenna_mode'     => $antMode,
            'total_width'      => $totalWidth,
            'crown_width'      => $crownWidth,
            'ut_width'         => $utWidth,
            'base_width'       => $baseWidth,
            'cap_width'        => $capWidth,
            'total_area_cm2'   => $totalAreaMm2 / 100.0,
            'antenna_area_cm2' => $areaAntMm2 / 100.0,
            'max_gauge'        => $maxGauge,
            'rows_by_key'      => $rowsByKey,
            'table_rows'       => $tableRows,
            'marking'          => self::resolveMarking($input, $totalWidth),
            'geom'             => [
                'is_half_draw' => $isHalfDraw, 'draw_width' => $drawWidth, 'x_cl' => $xCl,
                'y_ut_top' => $yUtTop, 'y_base_top' => $yBaseTop,
                'idx_sh_l' => $idxShL, 'idx_sh_r' => $idxShR,
                'x_sh_l' => $xShL, 'y_sh_l' => $yShL, 'x_sh_r' => $xShR, 'y_sh_r' => $yShR,
                'x_ut_bot_l' => $xUtBotL, 'x_ut_bot_r' => $xUtBotR,
                'x_ut_top_l' => $xUtTopL, 'x_ut_top_r' => $xUtTopR,
                'x_base_top_l' => $xBaseTopL, 'x_base_top_r' => $xBaseTopR,
                'x_tot_l' => $xTotL, 'x_tot_r' => $xTotR,
                'has_wing_l' => $hasWingL, 'has_wing_r' => $hasWingR,
                'wl_tip_ga' => $wtTipGa, 'wr_tip_ga' => $wtTipGa,
                'outer_pts' => $outerPts, 'crown_pts_tot' => $crownPtsTot, 'crown_pts_cap' => $crownPtsCap,
                'display_segs' => $displaySegs, 'antenna' => $antGeom,
            ],
        ];
    }
}

/**
 * ============================================================================
 * CLASS 2: TreadSvgRenderer
 * ============================================================================
 */
class TreadSvgRenderer
{
    private static function fmt(float $val, int $dec = 1): string
    {
        return number_format($val, $dec, '.', '');
    }

    private static function fmtClean(float $val): string
    {
        return rtrim(rtrim(number_format($val, 2, '.', ''), '0'), '.');
    }

    private static function polyStr(array $pts, callable $tx, callable $ty): string
    {
        return implode(' ', array_map(
            static fn($p): string => $tx((float)$p['x']) . ',' . $ty((float)$p['y']),
            $pts
        ));
    }

    private static function buildPolygons(array $res): array
    {
        $g        = $res['geom'];
        $outerPts = $g['outer_pts'];
        $nPts     = count($outerPts);
        $utEn     = !empty($res['ut_enabled']) && (float)$res['ut_ga'] > 0;
        $baseEn   = !empty($res['base_enabled']) && (float)$res['base_ga'] > 0;
        $yUt      = $g['y_ut_top'];
        $yBase    = $g['y_base_top'];

        $outer = array_merge([['x' => $outerPts[0]['x'], 'y' => 0.0]], $outerPts, [['x' => $outerPts[$nPts - 1]['x'], 'y' => 0.0]]);
        $cap   = array_merge([['x' => $g['x_base_top_l'], 'y' => $yBase]], $g['crown_pts_tot'], [['x' => $g['x_base_top_r'], 'y' => $yBase]]);

        $base = $baseEn ? [
            ['x' => $g['x_ut_top_l'], 'y' => $yUt], ['x' => $g['x_base_top_l'], 'y' => $yBase],
            ['x' => $g['x_base_top_r'], 'y' => $yBase], ['x' => $g['x_ut_top_r'], 'y' => $yUt],
        ] : [];

        $ut = $utEn ? [
            ['x' => $g['x_ut_bot_l'], 'y' => 0.0], ['x' => $g['x_ut_top_l'], 'y' => $yUt],
            ['x' => $g['x_ut_top_r'], 'y' => $yUt], ['x' => $g['x_ut_bot_r'], 'y' => 0.0],
        ] : [];

        $wtL = $g['has_wing_l'] ? [
            ['x' => 0.0, 'y' => 0.0],
            ['x' => 0.0, 'y' => $g['wl_tip_ga']],
            ['x' => $g['x_sh_l'], 'y' => $g['y_sh_l']],
            ['x' => $g['x_ut_bot_l'], 'y' => 0.0],
        ] : [];

        $wtR = $g['has_wing_r'] ? [
            ['x' => $g['x_ut_bot_r'], 'y' => 0.0],
            ['x' => $g['x_sh_r'], 'y' => $g['y_sh_r']],
            ['x' => $g['x_tot_r'], 'y' => $g['wr_tip_ga']],
            ['x' => $g['x_tot_r'], 'y' => 0.0],
        ] : [];

        $ant = [];
        if (!empty($g['antenna'])) {
            $a = $g['antenna'];
            $ant = [
                ['x' => $a['x1'], 'y' => $a['y_bot']], ['x' => $a['x1'], 'y' => $a['y_top_1']],
                ['x' => $a['x2'], 'y' => $a['y_top_2']], ['x' => $a['x2'], 'y' => $a['y_bot']],
            ];
        }

        return compact('outer', 'cap', 'base', 'ut', 'wtL', 'wtR', 'ant');
    }

    /**
     * [DIAGRAM KONTUR HITAM-PUTIH LEMBAR CETAK]
     */
    public static function renderSpecSheet(array $res): string
    {
        if (!empty($res['errors']) || empty($res['geom']) || $res['total_width'] <= 0) {
            return '<div style="padding:14px;color:#b91c1c;">Kontur Tread belum dapat digambar. Periksa peringatan input di atas.</div>';
        }

        $g      = $res['geom'];
        $isHalf = $g['is_half_draw'];
        $drawW  = $g['draw_width'];
        $maxGa  = max((float)$res['max_gauge'], 1.0);
        $utEn   = !empty($res['ut_enabled']) && (float)$res['ut_ga'] > 0;
        $baseEn = !empty($res['base_enabled']) && (float)$res['base_ga'] > 0;
        $polys  = self::buildPolygons($res);

        $svgW   = 920;
        $padL   = $isHalf ? 175 : 112;
        $padR   = $isHalf ? 195 : 26;
        $plotW  = $svgW - $padL - $padR;
        $scaleX = $plotW / $drawW;

        $dimTopY   = 18;
        $dimInnerY = 38;
        $segTextY  = $isHalf ? 62 : 66;
        $baseY     = 168;
        $maxPlotH  = 72;
        $scaleY    = $maxPlotH / $maxGa;

        $gaCapY = $baseY + 25;
        $gaWtY  = $baseY + 42;
        $gaTotY = $baseY + 59;
        $svgH   = $baseY + 74;

        $tx = static fn(float $x): float => round($padL + $x * $scaleX, 2);
        $ty = static fn(float $y): float => round($baseY - $y * $scaleY, 2);

        $svg = [];
        $svg[] = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 ' . $svgW . ' ' . $svgH . '" width="100%" style="display:block;font-family:Arial,Helvetica,sans-serif;">';
        $svg[] = '<defs>
            <marker id="tr-end" viewBox="0 0 10 10" refX="9" refY="5" markerWidth="6" markerHeight="6" orient="auto"><path d="M 0 1.5 L 10 5 L 0 8.5 z" fill="#111"/></marker>
            <marker id="tr-start" viewBox="0 0 10 10" refX="1" refY="5" markerWidth="6" markerHeight="6" orient="auto"><path d="M 10 1.5 L 0 5 L 10 8.5 z" fill="#111"/></marker>
        </defs>';

        $xLeftPx  = $tx(0.0); $xRightPx = $tx($drawW);
        $xShLPx   = $tx($g['x_sh_l']); $xShRPx = $tx($g['x_sh_r']);
        $totLbl   = self::fmtClean((float)$res['total_width']);
        $crownLbl = self::fmtClean((float)$res['crown_width']);

        if ($isHalf) {
            $svg[] = "<line x1='{$xLeftPx}' y1='10' x2='{$xLeftPx}' y2='" . ($baseY + 8) . "' stroke='#111' stroke-width='1.1'/>";
            $svg[] = "<line x1='{$xRightPx}' y1='" . ($dimTopY - 6) . "' x2='{$xRightPx}' y2='{$baseY}' stroke='#111' stroke-width='0.85'/>";
            $svg[] = "<line x1='{$xLeftPx}' y1='{$dimTopY}' x2='{$xRightPx}' y2='{$dimTopY}' stroke='#111' stroke-width='1.0' marker-end='url(#tr-end)'/>";
            $svg[] = "<text x='" . round(($xLeftPx + $xRightPx) / 2, 2) . "' y='" . ($dimTopY - 4) . "' text-anchor='middle' font-size='11.5' font-weight='bold' fill='#111'>{$totLbl}</text>";
            if ($g['has_wing_r']) {
                $svg[] = "<line x1='{$xShRPx}' y1='" . ($dimInnerY - 6) . "' x2='{$xShRPx}' y2='" . ($segTextY + 6) . "' stroke='#111' stroke-width='0.85'/>";
                $svg[] = "<line x1='{$xLeftPx}' y1='{$dimInnerY}' x2='{$xShRPx}' y2='{$dimInnerY}' stroke='#111' stroke-width='1.0' marker-end='url(#tr-end)'/>";
                $svg[] = "<text x='" . round(($xLeftPx + $xShRPx) / 2, 2) . "' y='" . ($dimInnerY - 4) . "' text-anchor='middle' font-size='11' font-weight='bold' fill='#111'>{$crownLbl}</text>";
            }
        } else {
            $svg[] = "<line x1='{$xLeftPx}' y1='12' x2='{$xLeftPx}' y2='{$baseY}' stroke='#111' stroke-width='0.85'/>";
            $svg[] = "<line x1='{$xRightPx}' y1='12' x2='{$xRightPx}' y2='{$baseY}' stroke='#111' stroke-width='0.85'/>";
            $svg[] = "<line x1='{$xLeftPx}' y1='{$dimTopY}' x2='{$xRightPx}' y2='{$dimTopY}' stroke='#111' stroke-width='1.0' marker-start='url(#tr-start)' marker-end='url(#tr-end)'/>";
            $svg[] = "<text x='" . round(($xLeftPx + $xRightPx) / 2, 2) . "' y='" . ($dimTopY - 4) . "' text-anchor='middle' font-size='11.5' font-weight='bold' fill='#111'>{$totLbl}</text>";
            if ($g['has_wing_l'] || $g['has_wing_r']) {
                $svg[] = "<line x1='{$xShLPx}' y1='" . ($dimInnerY - 5) . "' x2='{$xShLPx}' y2='" . ($segTextY + 6) . "' stroke='#111' stroke-width='0.85'/>";
                $svg[] = "<line x1='{$xShRPx}' y1='" . ($dimInnerY - 5) . "' x2='{$xShRPx}' y2='" . ($segTextY + 6) . "' stroke='#111' stroke-width='0.85'/>";
                $svg[] = "<line x1='{$xShLPx}' y1='{$dimInnerY}' x2='{$xShRPx}' y2='{$dimInnerY}' stroke='#111' stroke-width='1.0' marker-start='url(#tr-start)' marker-end='url(#tr-end)'/>";
                $svg[] = "<text x='" . round(($xShLPx + $xShRPx) / 2, 2) . "' y='" . ($dimInnerY - 4) . "' text-anchor='middle' font-size='11' font-weight='bold' fill='#111'>{$crownLbl}</text>";
            }
        }

        $segs = $g['display_segs'];
        $segCount = count($segs);
        foreach ($segs as $idx => $s) {
            $px1 = $tx($s['x1']); $px2 = $tx($s['x2']);
            $cx = round(($px1 + $px2) / 2, 2);
            $segW = $px2 - $px1;
            $fSize = ($segW < 18) ? '8.5' : (($segW < 28) ? '9.5' : '11');
            $svg[] = "<text x='{$cx}' y='{$segTextY}' text-anchor='middle' font-size='{$fSize}' fill='#111'>" . self::fmtClean($s['w']) . "</text>";
            if ($idx > 0 && $idx < $segCount) {
                $svg[] = "<line x1='{$px1}' y1='" . ($segTextY - 11) . "' x2='{$px1}' y2='" . ($segTextY + 3) . "' stroke='#111' stroke-width='0.85'/>";
            }
        }

        $svg[]  = '<polygon points="' . self::polyStr($polys['outer'], $tx, $ty) . '" fill="none" stroke="#111" stroke-width="1.35"/>';
        $hasAnt = !empty($g['antenna']);
        $ax1Px  = $hasAnt ? $tx($g['antenna']['x1']) : 0.0;
        $ax2Px  = $hasAnt ? $tx($g['antenna']['x2']) : 0.0;

        if ($utEn) {
            $yUtPx = $ty($g['y_ut_top']); $xUtL = $tx($g['x_ut_top_l']); $xUtR = $tx($g['x_ut_top_r']);
            if ($hasAnt) {
                if ($ax1Px > $xUtL + 0.4) $svg[] = "<line x1='{$xUtL}' y1='{$yUtPx}' x2='{$ax1Px}' y2='{$yUtPx}' stroke='#111' stroke-width='1.0'/>";
                if ($xUtR > $ax2Px + 0.4) $svg[] = "<line x1='{$ax2Px}' y1='{$yUtPx}' x2='{$xUtR}' y2='{$yUtPx}' stroke='#111' stroke-width='1.0'/>";
            } else {
                $svg[] = "<line x1='{$xUtL}' y1='{$yUtPx}' x2='{$xUtR}' y2='{$yUtPx}' stroke='#111' stroke-width='1.0'/>";
            }
        }
        if ($baseEn) {
            $yBasePx = $ty($g['y_base_top']); $xBaseL = $tx($g['x_base_top_l']); $xBaseR = $tx($g['x_base_top_r']);
            if ($hasAnt) {
                if ($ax1Px > $xBaseL + 0.4) $svg[] = "<line x1='{$xBaseL}' y1='{$yBasePx}' x2='{$ax1Px}' y2='{$yBasePx}' stroke='#111' stroke-width='1.0'/>";
                if ($xBaseR > $ax2Px + 0.4) $svg[] = "<line x1='{$ax2Px}' y1='{$yBasePx}' x2='{$xBaseR}' y2='{$yBasePx}' stroke='#111' stroke-width='1.0'/>";
            } else {
                $svg[] = "<line x1='{$xBaseL}' y1='{$yBasePx}' x2='{$xBaseR}' y2='{$yBasePx}' stroke='#111' stroke-width='1.0'/>";
            }
        }
        if ($g['has_wing_l']) $svg[] = "<line x1='" . $tx($g['x_sh_l']) . "' y1='" . $ty($g['y_sh_l']) . "' x2='" . $tx($g['x_ut_bot_l']) . "' y2='{$baseY}' stroke='#111' stroke-width='1.05'/>";
        if ($g['has_wing_r']) $svg[] = "<line x1='" . $tx($g['x_sh_r']) . "' y1='" . $ty($g['y_sh_r']) . "' x2='" . $tx($g['x_ut_bot_r']) . "' y2='{$baseY}' stroke='#111' stroke-width='1.05'/>";

        $xClPx = $tx($g['x_cl']);
        if (!$isHalf) {
            $yClTop = $ty(TreadEngine::evalCurve($g['outer_pts'], $g['x_cl']));
            $svg[] = "<line x1='{$xClPx}' y1='" . ($yClTop - 22) . "' x2='{$xClPx}' y2='" . ($baseY + 8) . "' stroke='#111' stroke-width='0.85' stroke-dasharray='6,2,1.5,2'/>";
            $svg[] = "<text x='{$xClPx}' y='" . ($yClTop - 25) . "' text-anchor='middle' font-size='9.5' font-weight='bold' fill='#111'>CL</text>";
        }
        if ($hasAnt) {
            $a = $g['antenna']; $ay1Px = $ty($a['y_top_1']); $ay2Px = $ty($a['y_top_2']); $yAntBot = $ty($a['y_bot']);
            if ($a['mode'] === 'standalone') {
                $svg[] = "<polygon points='{$ax1Px},{$baseY} {$ax1Px},{$ay1Px} {$ax2Px},{$ay2Px} {$ax2Px},{$baseY}' fill='#f1f5f9' stroke='none'/>";
                $svg[] = "<line x1='{$ax1Px}' y1='{$ay1Px}' x2='{$ax1Px}' y2='{$baseY}' stroke='#111' stroke-width='1.05'/>";
                $svg[] = "<line x1='{$ax2Px}' y1='{$ay2Px}' x2='{$ax2Px}' y2='{$baseY}' stroke='#111' stroke-width='1.05'/>";
            } else {
                $svg[] = "<line x1='{$ax1Px}' y1='{$ay1Px}' x2='{$ax1Px}' y2='{$yAntBot}' stroke='#111' stroke-width='1.05'/>";
                $svg[] = "<line x1='{$ax2Px}' y1='{$ay2Px}' x2='{$ax2Px}' y2='{$yAntBot}' stroke='#111' stroke-width='1.05'/>";
            }

            $offAbs = abs((float)$a['offset_cl']);
            if ($offAbs > 1e-4) {
                $targetEdge = ($a['offset_cl'] > 0) ? $ax1Px : $ax2Px;
                $edgeTopY   = ($a['offset_cl'] > 0) ? $ay1Px : $ay2Px;
                $yOffDim    = min($ay1Px, $ay2Px) - 10;
                $markers    = (abs($targetEdge - $xClPx) >= 14) ? " marker-start='url(#tr-start)' marker-end='url(#tr-end)'" : '';
                $svg[] = "<line x1='{$targetEdge}' y1='" . ($yOffDim - 4) . "' x2='{$targetEdge}' y2='{$edgeTopY}' stroke='#111' stroke-width='0.75'/>";
                $svg[] = "<line x1='{$xClPx}' y1='{$yOffDim}' x2='{$targetEdge}' y2='{$yOffDim}' stroke='#111' stroke-width='0.85'{$markers}/>";
                $svg[] = "<text x='" . round(($xClPx + $targetEdge) / 2, 2) . "' y='" . ($yOffDim - 3) . "' text-anchor='middle' font-size='9' font-weight='bold' fill='#111'>" . self::fmtClean($offAbs) . "</text>";
            }
            $svg[] = "<text x='" . round(($ax1Px + $ax2Px) / 2, 2) . "' y='" . ($baseY + 13) . "' text-anchor='middle' font-size='8.5' font-weight='bold' fill='#111'>" . self::fmtClean((float)$a['width']) . "</text>";
        }

        $svg[] = "<text x='8' y='{$gaCapY}' font-size='10.5' fill='#111'>CAP GA.</text>";
        $svg[] = "<text x='8' y='{$gaWtY}' font-size='10.5' fill='#111'>WT GA.</text>";
        $svg[] = "<text x='8' y='{$gaTotY}' font-size='10.5' fill='#111'>TOTAL GA. (UT GA.)</text>";

        $nCrown = count($g['crown_pts_cap']);
        $gaFont = ($nCrown > 15) ? '8.5' : (($nCrown > 10) ? '9.5' : '10.5');
        $lastCapX = -999.0;
        foreach ($g['crown_pts_cap'] as $i => $pt) {
            $px = $tx($pt['x']);
            if ($px - $lastCapX < 18) $px = $lastCapX + 18;
            $lastCapX = $px;
            $svg[] = "<text x='{$px}' y='{$gaCapY}' text-anchor='middle' font-size='{$gaFont}' fill='#111'>" . self::fmt($pt['y'], 1) . "</text>";
            $svg[] = "<text x='{$px}' y='{$gaTotY}' text-anchor='middle' font-size='{$gaFont}' fill='#111'>" . self::fmt($g['crown_pts_tot'][$i]['y'], 1) . "</text>";
        }
        if ($g['has_wing_l']) $svg[] = "<text x='" . $tx(0.0) . "' y='{$gaTotY}' text-anchor='middle' font-size='{$gaFont}' fill='#111'>" . self::fmt($g['wl_tip_ga'], 1) . "</text>";
        if ($g['has_wing_r']) {
            $xR = $tx($g['x_tot_r']); $wTxt = self::fmt($g['wr_tip_ga'], 1);
            if ($isHalf) $svg[] = "<text x='{$xR}' y='{$gaWtY}' text-anchor='middle' font-size='{$gaFont}' fill='#111'>{$wTxt}</text>";
            $svg[] = "<text x='{$xR}' y='{$gaTotY}' text-anchor='middle' font-size='{$gaFont}' fill='#111'>{$wTxt}</text>";
        }

        $svg[] = '</svg>';
        return implode("\n", $svg);
    }

    /**
     * [GRAFIK PRATINJAU KONTUR BERWARNA — LIVE SYNC 1]
     */
    public static function renderPreviewChart(array $res): string
    {
        if (!empty($res['errors']) || empty($res['geom']) || $res['total_width'] <= 0) return '';

        $g     = $res['geom'];
        $drawW = $g['draw_width'];
        $maxY  = max(8.0, ceil((float)$res['max_gauge'] + 2.0));
        $polys = self::buildPolygons($res);
        $rows  = $res['rows_by_key'];

        $legendItems = [];
        if (!empty($rows['cap']))  $legendItems[] = ['fill' => TreadEngine::COLORS['cap']['fill'],  'stroke' => TreadEngine::COLORS['cap']['stroke'],  'label' => $rows['cap']['name'] . ' (' . number_format((float)$rows['cap']['sec_area_cm2'], 3, '.', '') . ' cm²)'];
        if (!empty($rows['base'])) $legendItems[] = ['fill' => TreadEngine::COLORS['base']['fill'], 'stroke' => TreadEngine::COLORS['base']['stroke'], 'label' => 'Base Tread (' . number_format((float)$rows['base']['sec_area_cm2'], 3, '.', '') . ' cm²)'];
        if (!empty($rows['ut']))   $legendItems[] = ['fill' => TreadEngine::COLORS['ut']['fill'],   'stroke' => TreadEngine::COLORS['ut']['stroke'],   'label' => 'Under Tread (' . number_format((float)$rows['ut']['sec_area_cm2'], 3, '.', '') . ' cm²)'];
        if (!empty($rows['wt']))   $legendItems[] = ['fill' => TreadEngine::COLORS['wt']['fill'],   'stroke' => TreadEngine::COLORS['wt']['stroke'],   'label' => 'WT (' . number_format((float)$rows['wt']['sec_area_cm2'], 3, '.', '') . ' cm²)'];
        if (!empty($g['antenna'])) {
            $tag = ($g['antenna']['mode'] === 'standalone') ? 'Compd Terpisah' : 'Gabung UT';
            $legendItems[] = ['fill' => TreadEngine::COLORS['ant']['fill'], 'stroke' => TreadEngine::COLORS['ant']['stroke'], 'label' => 'Antena (' . number_format((float)$res['antenna_area_cm2'], 3, '.', '') . ' cm² ' . $tag . ')'];
        }

        $w = 1080; $padL = 44; $padR = 24; $padT = 28; $plotH = 225; $padB = 62;
        $h = $padT + $plotH + $padB; $plotW = $w - $padL - $padR;
        $tx = static fn(float $x): float => round($padL + ($x / $drawW) * $plotW, 2);
        $ty = static fn(float $y): float => round($padT + $plotH - ($y / $maxY) * $plotH, 2);

        $svg = [];
        $svg[] = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 ' . $w . ' ' . $h . '" width="100%" style="display:block;background:#fff;font-family:Segoe UI,Arial,sans-serif;">';

        $stepY = ($maxY > 14) ? 2 : 1;
        for ($y = 0; $y <= $maxY; $y += $stepY) {
            $py = $ty((float)$y);
            $svg[] = "<line x1='{$padL}' y1='{$py}' x2='" . ($w - $padR) . "' y2='{$py}' stroke='#e2e8f0' stroke-width='1'/>";
            $svg[] = "<text x='" . ($padL - 8) . "' y='" . ($py + 4) . "' text-anchor='end' font-size='11' fill='#64748b'>{$y}</text>";
        }
        $stepX = ($drawW > 180) ? 20 : 10;
        for ($x = 0; $x <= $drawW; $x += $stepX) {
            $px = $tx((float)$x);
            $svg[] = "<line x1='{$px}' y1='{$padT}' x2='{$px}' y2='" . ($padT + $plotH) . "' stroke='#f1f5f9' stroke-width='1'/>";
            $svg[] = "<text x='{$px}' y='" . ($padT + $plotH + 16) . "' text-anchor='middle' font-size='11' fill='#64748b'>{$x}</text>";
        }
        $svg[] = "<line x1='{$padL}' y1='{$ty(0.0)}' x2='" . ($w - $padR) . "' y2='{$ty(0.0)}' stroke='#64748b' stroke-width='1.2'/>";

        foreach ([['cap',$polys['cap'],0.82,1.4],['base',$polys['base'],0.90,1.5],['ut',$polys['ut'],0.92,1.5],['wt',$polys['wtL'],0.92,1.5],['wt',$polys['wtR'],0.92,1.5]] as [$ck,$pts,$op,$sw]) {
            if (!empty($pts)) $svg[] = '<polygon points="' . self::polyStr($pts, $tx, $ty) . '" fill="' . TreadEngine::COLORS[$ck]['fill'] . '" fill-opacity="' . $op . '" stroke="' . TreadEngine::COLORS[$ck]['stroke'] . '" stroke-width="' . $sw . '"/>';
        }

        if (!empty($polys['ant']) && !empty($g['antenna'])) {
            $a = $g['antenna']; $ax1Px = $tx($a['x1']); $ax2Px = $tx($a['x2']); $ay1Px = $ty($a['y_top_1']); $ay2Px = $ty($a['y_top_2']); $yBot = $ty($a['y_bot']);
            if ($a['mode'] === 'merge_ut') {
                $svg[] = '<polygon points="' . self::polyStr($polys['ant'], $tx, $ty) . '" fill="' . TreadEngine::COLORS['ant']['fill'] . '" fill-opacity="0.95" stroke="none"/>';
                $svg[] = "<line x1='{$ax1Px}' y1='{$ay1Px}' x2='{$ax1Px}' y2='{$yBot}' stroke='" . TreadEngine::COLORS['ant']['stroke'] . "' stroke-width='1.8'/>";
                $svg[] = "<line x1='{$ax2Px}' y1='{$ay2Px}' x2='{$ax2Px}' y2='{$yBot}' stroke='" . TreadEngine::COLORS['ant']['stroke'] . "' stroke-width='1.8'/>";
            } else {
                $svg[] = '<polygon points="' . self::polyStr($polys['ant'], $tx, $ty) . '" fill="' . TreadEngine::COLORS['ant']['fill'] . '" fill-opacity="0.95" stroke="' . TreadEngine::COLORS['ant']['stroke'] . '" stroke-width="1.8"/>';
            }
        }

        $xClPx = $tx($g['x_cl']);
        $svg[] = "<line x1='{$xClPx}' y1='" . ($padT - 6) . "' x2='{$xClPx}' y2='" . ($padT + $plotH) . "' stroke='#475569' stroke-width='1.2' stroke-dasharray='5,3'/>";
        $svg[] = "<text x='{$xClPx}' y='" . ($padT - 10) . "' text-anchor='middle' font-size='10.5' font-weight='700' fill='#334155'>CL</text>";

        $svg[] = '<polyline points="' . self::polyStr($g['outer_pts'], $tx, $ty) . '" fill="none" stroke="#ea580c" stroke-width="2.1"/>';
        $lastLblX = -999.0;
        foreach ($g['outer_pts'] as $p) {
            $cx = $tx($p['x']); $cy = $ty($p['y']);
            $isMidWt = (($p['zone'] ?? 'crown') === 'wt_mid');
            if ($isMidWt) {
                $svg[] = "<circle cx='{$cx}' cy='{$cy}' r='2.2' fill='#fff' stroke='#059669' stroke-width='1.4'/>";
            } else {
                $svg[] = "<circle cx='{$cx}' cy='{$cy}' r='3' fill='#ea580c'/>";
                if ($cx - $lastLblX >= 24) {
                    $svg[] = "<text x='{$cx}' y='" . ($cy - 8) . "' text-anchor='middle' font-size='10' font-weight='600' fill='#9a3412'>" . number_format($p['y'], 1, '.', '') . "</text>";
                    $lastLblX = $cx;
                }
            }
        }

        $colW = floor($plotW / max(1, count($legendItems)));
        foreach ($legendItems as $i => $item) {
            $lx = $padL + ($i * $colW); $ly = $padT + $plotH + 44;
            $svg[] = "<rect x='{$lx}' y='" . ($ly - 10) . "' width='12' height='12' fill='{$item['fill']}' stroke='{$item['stroke']}' stroke-width='1.5'/>";
            $svg[] = "<text x='" . ($lx + 16) . "' y='{$ly}' font-size='11' fill='#1e293b'>" . htmlspecialchars($item['label'], ENT_QUOTES, 'UTF-8') . "</text>";
        }

        $svg[] = '</svg>';
        return implode("\n", $svg);
    }

    /**
     * [TAHAP 2: BLOK KODE BESAR + MARKING HORIZONTAL 2 mm (±1 mm) + PENGGARIS FLEKSIBEL 1:1 mm]
     */
    public static function renderMarkingBlock(array $res, bool $forPrint = false): string
    {
        $m       = $res['marking'] ?? [];
        $enabled = !empty($m['enabled']);
        $isLeft  = (($m['side'] ?? 'right') === 'left');
        $bigCode = htmlspecialchars((string)($m['big_code'] ?? ''), ENT_QUOTES, 'UTF-8');
        $slots   = $m['slots'] ?? [];

        $svgW      = 188.0;
        $svgH      = 118.0;
        $yRulTop   = 4.0;
        $yRulBot   = 114.0;
        $xRulStart = 160.0;

        $yCl   = $isLeft ? 94.0 : 24.0;
        $mmMin = $isLeft ? -90  : -20;
        $mmMax = $isLeft ? 20   : 90;
        $dir   = $isLeft ? -1.0 : 1.0;

        $midL = 28.0; $midR = 128.0; $midW = $midR - $midL; $midC = ($midL + $midR) / 2.0;

        $sizeAttr = $forPrint
            ? 'width="188mm" height="118mm" style="display:block;width:188mm;height:118mm;font-family:Arial,Helvetica,sans-serif;"'
            : 'width="100%" style="display:block;max-width:760px;height:auto;margin:0 auto;background:#fff;font-family:Arial,Helvetica,sans-serif;"';

        $svg = [];
        $svg[] = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 ' . $svgW . ' ' . $svgH . '" ' . $sizeAttr . '>';

        if ($bigCode !== '') {
            $yCode = $isLeft ? 109.5 : 19.5;
            $svg[] = "<text x='{$midC}' y='{$yCode}' text-anchor='middle' font-family='Georgia,Times New Roman,serif' font-size='14.5' font-weight='bold' letter-spacing='0.5' fill='#111'>{$bigCode}</text>";
        }

        $svg[] = "<line x1='2' y1='{$yCl}' x2='{$xRulStart}' y2='{$yCl}' stroke='#111' stroke-width='0.55'/>";

        if ($enabled && !empty($slots)) {
            foreach ($slots as $s) {
                $yM = round($yCl + $dir * (float)$s['cum_cl'], 3);
                if ($yM < $yRulTop - 0.1 || $yM > $yRulBot + 0.1) continue;
                $yTop = round($yM - 1.0, 3);
                $yBot = round($yM + 1.0, 3);
                $hex  = $s['hex'];

                $svg[] = "<rect x='2' y='{$yTop}' width='" . ($xRulStart - 2.0) . "' height='2.0' fill='{$hex}' stroke='none'/>";
                $svg[] = "<line x1='2' y1='{$yTop}' x2='{$xRulStart}' y2='{$yTop}' stroke='#111111' stroke-width='0.22'/>";
                $svg[] = "<line x1='2' y1='{$yBot}' x2='{$xRulStart}' y2='{$yBot}' stroke='#111111' stroke-width='0.22'/>";
                $svg[] = "<line x1='2' y1='{$yM}' x2='{$xRulStart}' y2='{$yM}' stroke='#111111' stroke-width='0.28'/>";
            }
        }

        if (!$isLeft) {
            $svg[] = "<rect x='{$midL}' y='25' width='{$midW}' height='88' fill='#ffffff' stroke='none'/>";
            $yBrkBot = 37.0; $yBrkTop = 33.5; $yBrkCol = 31.8; $yBrkNum = 35.6; $yBrkCl = 29.8;
            $yGridTop = 39.5;
            $yDispTop = 53.0; $dispH = 59.0;
        } else {
            $svg[] = "<rect x='{$midL}' y='5' width='{$midW}' height='88' fill='#ffffff' stroke='none'/>";
            $yDispTop = 6.0;  $dispH = 59.0;
            $yGridTop = 67.5;
            $yBrkBot = 91.5; $yBrkTop = 88.0; $yBrkCol = 86.2; $yBrkNum = 90.0; $yBrkCl = 84.5;
        }

        $cellW  = 20.0;
        $xStart = 44.0;
        $svg[]  = "<text x='" . ($xStart + 3 * $cellW + 2.5) . "' y='{$yBrkCl}' font-size='3.0' font-weight='bold' fill='#111'>CL</text>";

        for ($k = 0; $k < 3; $k++) {
            $x1 = $xStart + (2 - $k) * $cellW;
            $x2 = $x1 + $cellW;
            $xc = ($x1 + $x2) / 2.0;

            $svg[] = "<polyline points='{$x1},{$yBrkTop} {$x1},{$yBrkBot} {$x2},{$yBrkBot} {$x2},{$yBrkTop}' fill='none' stroke='#111' stroke-width='0.38'/>";

            if ($enabled && isset($slots[$k])) {
                $s     = $slots[$k];
                $cName = htmlspecialchars($s['color'], ENT_QUOTES, 'UTF-8');
                $dLbl  = self::fmtClean((float)$s['dist']);
                $tCol  = $s['text'];
                $svg[] = "<text x='{$xc}' y='{$yBrkCol}' text-anchor='middle' font-size='2.8' font-weight='bold' fill='{$tCol}'>{$cName}</text>";
                $svg[] = "<text x='{$xc}' y='{$yBrkNum}' text-anchor='middle' font-size='2.9' font-weight='bold' fill='#111'>{$dLbl}</text>";
            }
        }

        $gridH = 11.0;
        $svg[] = "<rect x='{$midL}' y='{$yGridTop}' width='{$midW}' height='{$gridH}' fill='#ffffff' stroke='#111' stroke-width='0.35'/>";
        $svg[] = "<line x1='{$midL}' y1='" . ($yGridTop + $gridH / 2.0) . "' x2='{$midR}' y2='" . ($yGridTop + $gridH / 2.0) . "' stroke='#111' stroke-width='0.3'/>";
        foreach ([44.0, 64.0, 84.0, 104.0] as $vx) {
            $svg[] = "<line x1='{$vx}' y1='{$yGridTop}' x2='{$vx}' y2='" . ($yGridTop + $gridH) . "' stroke='#111' stroke-width='0.3'/>";
        }

        $svg[] = "<rect x='{$midL}' y='{$yDispTop}' width='{$midW}' height='{$dispH}' fill='#ffffff' stroke='#111' stroke-width='0.35'/>";
        $svg[] = "<line x1='{$midL}' y1='" . ($yDispTop + 6.0) . "' x2='{$midR}' y2='" . ($yDispTop + 6.0) . "' stroke='#111' stroke-width='0.3'/>";
        $svg[] = "<text x='{$midC}' y='" . ($yDispTop + 4.3) . "' text-anchor='middle' font-size='3.1' text-decoration='underline' fill='#111'>Disposisi Tech Extruding ke Diesman</text>";
        $svg[] = "<line x1='{$midL}' y1='" . ($yDispTop + 32.5) . "' x2='{$midR}' y2='" . ($yDispTop + 32.5) . "' stroke='#111' stroke-width='0.3'/>";

        for ($mm = $mmMin; $mm <= $mmMax; $mm++) {
            $ry = $yCl + (float)$mm;
            if ($mm % 10 === 0) {
                $svg[] = "<line x1='{$xRulStart}' y1='{$ry}' x2='180.5' y2='{$ry}' stroke='#111' stroke-width='0.35'/>";
                $lbl   = ($mm === 0) ? '0' : (string)$mm;
                $svg[] = "<text x='181.5' y='" . ($ry + 1.0) . "' font-size='2.65' font-weight='bold' fill='#111'>{$lbl}</text>";
            } elseif ($mm % 5 === 0) {
                $svg[] = "<line x1='{$xRulStart}' y1='{$ry}' x2='175.5' y2='{$ry}' stroke='#111' stroke-width='0.28'/>";
            } else {
                $svg[] = "<line x1='{$xRulStart}' y1='{$ry}' x2='171.0' y2='{$ry}' stroke='#111' stroke-width='0.20'/>";
            }
        }

        $svg[] = '</svg>';
        return implode("\n", $svg);
    }
}