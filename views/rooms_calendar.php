<div class="section-header">
    <h1 class="section-title">Room Occupancy & Planning</h1>
    <div style="display: flex; gap: 12px; align-items: center;">
        <form method="get" action="/rooms-calendar.php" style="display: flex; gap: 8px;">
            <a href="/rooms-calendar.php?start_date=<?= $prevStart ?>" class="btn" style="padding: 8px 16px; background: #fff; border: 1px solid var(--border); color: var(--text); box-shadow: none;">← Previous</a>
            <input type="date" name="start_date" value="<?= $currentStart ?>" onchange="this.form.submit()" style="padding: 8px; border-radius: 8px; border: 1px solid var(--border);">
            <a href="/rooms-calendar.php?start_date=<?= $nextStart ?>" class="btn" style="padding: 8px 16px; background: #fff; border: 1px solid var(--border); color: var(--text); box-shadow: none;">Next →</a>
        </form>
        <div class="pill">Next 30 Days Overview</div>
    </div>
</div>

<div class="card" style="padding: 32px;">
    <div class="grid" style="grid-template-columns: repeat(7, 1fr); gap: 16px; min-width: 1000px;">
        <!-- Header -->
        <?php 
        $daysOfWeek = ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'];
        foreach ($daysOfWeek as $dow): ?>
            <div style="text-align: center; font-weight: 800; font-size: 12px; text-transform: uppercase; color: var(--muted); letter-spacing: 0.1em; padding-bottom: 12px;">
                <?= $dow ?>
            </div>
        <?php endforeach; ?>

        <?php 
        // Pad the start of the month if needed to align with days of week
        $firstDay = reset($days)['date'];
        $padding = (int)$firstDay->format('N') - 1;
        for ($p = 0; $p < $padding; $p++): ?>
            <div style="aspect-ratio: 1/1;"></div>
        <?php endfor; ?>

        <?php foreach ($days as $day): ?>
            <?php 
                $has = !empty($day['bookings']);
                $dateStr = $day['date']->format('Y-m-d');
                $isToday = $dateStr === date('Y-m-d');
            ?>
            <div class="card" style="padding: 12px; aspect-ratio: 1/1.1; display: flex; flex-direction: column; overflow: hidden; position: relative; 
                 <?= $isToday ? 'border: 2px solid var(--accent);' : '' ?> 
                 <?= $has ? 'background: #f8fafc; border-color: var(--accent-soft);' : 'background: #fff;' ?>
                 box-shadow: <?= $has ? 'var(--shadow)' : 'none' ?>;">
                
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
                    <span style="font-size: 16px; font-weight: 800; <?= $isToday ? 'color: var(--accent);' : 'color: var(--text);' ?>">
                        <?= $day['date']->format('j') ?>
                    </span>
                    <span style="font-size: 10px; font-weight: 700; color: var(--muted); text-transform: uppercase;">
                        <?= $day['date']->format('M') ?>
                    </span>
                </div>

                <div style="flex: 1; display: flex; flex-direction: column; gap: 4px; overflow-y: auto; padding-right: 2px;" class="mini-scroll">
                    <?php if ($has): ?>
                        <?php foreach ($day['bookings'] as $b): ?>
                            <?php 
                                $statusColor = 'var(--accent)';
                                if ($b['status'] === 'checked_in') $statusColor = 'var(--success)';
                                if ($b['status'] === 'maintenance') $statusColor = 'var(--danger)';
                            ?>
                            <div style="font-size: 10px; padding: 4px 8px; border-radius: 6px; background: #fff; border-left: 3px solid <?= $statusColor ?>; box-shadow: 0 1px 2px rgba(0,0,0,0.05); color: var(--text);">
                                <div style="font-weight: 700; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                    Room <?= htmlspecialchars($b['room']) ?>
                                </div>
                                <div style="font-size: 9px; opacity: 0.8; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                    <?= htmlspecialchars($b['guest_name']) ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div style="flex: 1; display: flex; align-items: center; justify-content: center; opacity: 0.1; font-size: 24px;">
                            🛌
                        </div>
                    <?php endif; ?>
                </div>

                <?php if ($isToday): ?>
                    <div style="position: absolute; bottom: 0; left: 0; right: 0; height: 3px; background: var(--accent);"></div>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<div class="grid grid-4" style="margin-top: 24px;">
    <div style="display: flex; align-items: center; gap: 10px; font-size: 13px;">
        <div style="width: 12px; height: 12px; border-radius: 3px; background: var(--accent);"></div> <span>Reserved</span>
    </div>
    <div style="display: flex; align-items: center; gap: 10px; font-size: 13px;">
        <div style="width: 12px; height: 12px; border-radius: 3px; background: var(--success);"></div> <span>Checked In</span>
    </div>
    <div style="display: flex; align-items: center; gap: 10px; font-size: 13px;">
        <div style="width: 12px; height: 12px; border-radius: 3px; background: var(--danger);"></div> <span>Maintenance</span>
    </div>
    <div style="display: flex; align-items: center; gap: 10px; font-size: 13px;">
        <div style="width: 12px; height: 12px; border-radius: 3px; border: 1px solid var(--accent); background: #fff;"></div> <span>Today</span>
    </div>
</div>

<style>
.mini-scroll::-webkit-scrollbar { width: 3px; }
.mini-scroll::-webkit-scrollbar-thumb { background: var(--border); border-radius: 10px; }
</style>
