<div class="section-header">
    <h1 class="section-title">Marquee Events Schedule</h1>
    <div style="display: flex; gap: 12px; align-items: center;">
        <form method="get" action="/events-calendar.php" style="display: flex; gap: 8px;">
            <a href="/events-calendar.php?start_date=<?= $prevStart ?>" class="btn" style="padding: 8px 16px; background: #fff; border: 1px solid var(--border); color: var(--text); box-shadow: none;">← Previous</a>
            <input type="date" name="start_date" value="<?= $currentStart ?>" onchange="this.form.submit()" style="padding: 8px; border-radius: 8px; border: 1px solid var(--border);">
            <a href="/events-calendar.php?start_date=<?= $nextStart ?>" class="btn" style="padding: 8px 16px; background: #fff; border: 1px solid var(--border); color: var(--text); box-shadow: none;">Next →</a>
        </form>
        <div class="pill">Next 30 Days Hall Bookings</div>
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
        // Pad the start if needed
        $firstDay = reset($days)['date'];
        $padding = (int)$firstDay->format('N') - 1;
        for ($p = 0; $p < $padding; $p++): ?>
            <div style="aspect-ratio: 1/1;"></div>
        <?php endfor; ?>

        <?php foreach ($days as $day): ?>
            <?php 
                $has = !empty($day['events']);
                $dateStr = $day['date']->format('Y-m-d');
                $isToday = $dateStr === date('Y-m-d');
            ?>
            <div class="card" style="padding: 12px; aspect-ratio: 1/1.1; display: flex; flex-direction: column; overflow: hidden; position: relative; 
                 <?= $isToday ? 'border: 2px solid var(--accent-2);' : '' ?> 
                 <?= $has ? 'background: #fdf2f8; border-color: #fbcfe8;' : 'background: #fff;' ?>
                 box-shadow: <?= $has ? 'var(--shadow)' : 'none' ?>;">
                
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
                    <span style="font-size: 16px; font-weight: 800; <?= $isToday ? 'color: var(--accent-2);' : 'color: var(--text);' ?>">
                        <?= $day['date']->format('j') ?>
                    </span>
                    <span style="font-size: 10px; font-weight: 700; color: var(--muted); text-transform: uppercase;">
                        <?= $day['date']->format('M') ?>
                    </span>
                </div>

                <div style="flex: 1; display: flex; flex-direction: column; gap: 4px; overflow-y: auto; padding-right: 2px;" class="mini-scroll">
                    <?php if ($has): ?>
                        <?php foreach ($day['events'] as $ev): ?>
                            <?php 
                                $slotColor = strtolower($ev['slot']) === 'evening' ? '#ec4899' : '#f59e0b';
                            ?>
                            <div style="font-size: 10px; padding: 4px 8px; border-radius: 6px; background: #fff; border-left: 3px solid <?= $slotColor ?>; box-shadow: 0 1px 2px rgba(0,0,0,0.05); color: var(--text);">
                                <div style="font-weight: 700; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; color: <?= $slotColor ?>;">
                                    <?= htmlspecialchars($ev['hall_name'] ?? 'Hall') ?>
                                </div>
                                <div style="font-size: 9px; font-weight: 600; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                    <?= htmlspecialchars($ev['name']) ?>
                                </div>
                                <div class="muted" style="font-size: 8px; text-transform: uppercase;">
                                    <?= htmlspecialchars($ev['slot']) ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div style="flex: 1; display: flex; align-items: center; justify-content: center; opacity: 0.1; font-size: 24px;">
                            🎪
                        </div>
                    <?php endif; ?>
                </div>

                <?php if ($isToday): ?>
                    <div style="position: absolute; bottom: 0; left: 0; right: 0; height: 3px; background: var(--accent-2);"></div>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<div class="grid grid-4" style="margin-top: 24px;">
    <div style="display: flex; align-items: center; gap: 10px; font-size: 13px;">
        <div style="width: 12px; height: 12px; border-radius: 3px; background: #f59e0b;"></div> <span>Morning Slot</span>
    </div>
    <div style="display: flex; align-items: center; gap: 10px; font-size: 13px;">
        <div style="width: 12px; height: 12px; border-radius: 3px; background: #ec4899;"></div> <span>Evening Slot</span>
    </div>
    <div style="display: flex; align-items: center; gap: 10px; font-size: 13px;">
        <div style="width: 12px; height: 12px; border-radius: 3px; border: 1px solid var(--accent-2); background: #fff;"></div> <span>Today</span>
    </div>
</div>

<style>
.mini-scroll::-webkit-scrollbar { width: 3px; }
.mini-scroll::-webkit-scrollbar-thumb { background: var(--border); border-radius: 10px; }
</style>
