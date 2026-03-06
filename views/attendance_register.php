<div class="section-header">
    <h1 class="section-title">Attendance Register</h1>
    <form method="get" action="/attendance-register.php" style="display:flex; gap:10px; align-items:center;">
        <input type="month" name="month" value="<?= htmlspecialchars($month) ?>" onchange="this.form.submit()" style="padding:8px; border-radius:8px; border:1px solid var(--border);">
    </form>
</div>

<div class="card" style="padding: 0; overflow: hidden;">
    <div style="overflow-x: auto;">
        <table style="width: 100%; border-collapse: collapse; min-width: 1000px;">
            <thead>
                <tr>
                    <th style="position: sticky; left: 0; background: #fff; z-index: 5; border-right: 2px solid var(--border); min-width: 180px;">Staff Name</th>
                    <?php for ($d = 1; $d <= $daysInMonth; $d++): ?>
                        <th style="text-align: center; font-size: 11px; padding: 10px 4px; min-width: 30px; border-right: 1px solid var(--border);">
                            <?= $d ?><br>
                            <span class="muted" style="font-weight: 400;"><?= date('D', strtotime("$month-$d"))[0] ?></span>
                        </th>
                    <?php endfor; ?>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($staff as $s): ?>
                    <tr>
                        <td style="position: sticky; left: 0; background: #fff; z-index: 4; font-weight: 600; border-right: 2px solid var(--border); padding: 12px 16px;">
                            <?= htmlspecialchars($s['name']) ?>
                        </td>
                        <?php for ($d = 1; $d <= $daysInMonth; $d++): ?>
                            <?php 
                                $currentDate = date('Y-m-d', strtotime("$month-$d"));
                                $status = ''; // P, L, A, LV
                                $color = '';
                                $timeIn = '';
                                $timeOut = '';
                                
                                // Check for leave
                                if (isset($leaves[$s['id']])) {
                                    foreach ($leaves[$s['id']] as $l) {
                                        if ($currentDate >= $l['start_date'] && $currentDate <= $l['end_date']) {
                                            $status = 'LV';
                                            $color = '#7c3aed'; // Purple
                                            break;
                                        }
                                    }
                                }
                                
                                // Check for shift (Presence)
                                if (!$status && isset($shifts[$s['id']])) {
                                    foreach ($shifts[$s['id']] as $shift) {
                                        if ($shift['date'] === $currentDate) {
                                            $status = 'P';
                                            $color = '#10b981'; // Green
                                            $timeIn = date('H:i', strtotime($shift['clock_in']));
                                            $timeOut = $shift['clock_out'] ? date('H:i', strtotime($shift['clock_out'])) : '--:--';
                                            
                                            // Check if late
                                            if (isset($rosters[$s['id']][$currentDate])) {
                                                $scheduled = $rosters[$s['id']][$currentDate];
                                                if (time(strtotime($shift['clock_in'])) > time(strtotime($scheduled . ' +15 minutes'))) {
                                                    $status = 'L';
                                                    $color = '#f59e0b'; // Amber
                                                }
                                            }
                                            break;
                                        }
                                    }
                                }
                                
                                // Mark as Absent if past date and no presence/leave
                                if (!$status && $currentDate < date('Y-m-d')) {
                                    $status = 'A';
                                    $color = '#ef4444'; // Red
                                }
                            ?>
                            <td style="text-align: center; padding: 6px 2px; border-right: 1px solid var(--border); vertical-align: middle;">
                                <?php if ($status): ?>
                                    <div title="<?= $status === 'P' ? 'Present' : ($status === 'L' ? 'Late' : ($status === 'A' ? 'Absent' : 'Leave')) ?>" 
                                         style="width: 36px; height: 42px; border-radius: 6px; background: <?= $color ?>; color: white; display: flex; flex-direction: column; align-items: center; justify-content: center; margin: 0 auto; line-height: 1.1;">
                                        <div style="font-size: 11px; font-weight: 900;"><?= $status ?></div>
                                        <?php if ($timeIn): ?>
                                            <div style="font-size: 8px; font-weight: 500; opacity: 0.9; margin-top: 2px;">
                                                <?= $timeIn ?><br><?= $timeOut ?>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                <?php endif; ?>
                            </td>
                        <?php endfor; ?>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="grid grid-4" style="margin-top: 24px;">
    <div style="display: flex; align-items: center; gap: 10px; font-size: 13px;">
        <div style="width: 16px; height: 16px; border-radius: 4px; background: #10b981;"></div> <span>P: Present</span>
    </div>
    <div style="display: flex; align-items: center; gap: 10px; font-size: 13px;">
        <div style="width: 16px; height: 16px; border-radius: 4px; background: #f59e0b;"></div> <span>L: Late (>15m)</span>
    </div>
    <div style="display: flex; align-items: center; gap: 10px; font-size: 13px;">
        <div style="width: 16px; height: 16px; border-radius: 4px; background: #ef4444;"></div> <span>A: Absent</span>
    </div>
    <div style="display: flex; align-items: center; gap: 10px; font-size: 13px;">
        <div style="width: 16px; height: 16px; border-radius: 4px; background: #7c3aed;"></div> <span>LV: Approved Leave</span>
    </div>
</div>

<style>
/* Fix table header background on scroll */
th { background: #fff !important; }
tbody tr:hover td { background: #f1f5f9 !important; }
tbody tr:hover td:first-child { background: #f1f5f9 !important; }
</style>
