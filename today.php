<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 1. If form is posted from index.php, capture data clean
if ($_SERVER["REQUEST_METHOD"] == "POST" && !isset($_POST['is_submitting_checklist'])) {
    $_SESSION['tracker_data'] = $_POST;
    $_SESSION['checklist_status'] = []; // Clear old checkboxes since we got a new layout
}

// 2. Handle checklist state processing
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['is_submitting_checklist'])) {
    $_SESSION['checklist_status'] = $_POST['checked_tasks'] ?? [];
}

// Read targets safely from application session scope
$targets = [
    'food' => $_SESSION['tracker_data']['foodIntake'] ?? '',
    'water' => $_SESSION['tracker_data']['waterLiters'] ?? '',
    'exercise' => $_SESSION['tracker_data']['exerciseMinutes'] ?? '',
    'walking' => $_SESSION['tracker_data']['walkingSteps'] ?? '',
    'yoga' => $_SESSION['tracker_data']['yogaMinutes'] ?? '',
    'meditation' => $_SESSION['tracker_data']['meditationMinutes'] ?? '',
    'nature' => $_SESSION['tracker_data']['natureTime'] ?? '',
    'journal' => $_SESSION['tracker_data']['journalWriting'] ?? '',
    'gratitude' => $_SESSION['tracker_data']['gratitudeFocus'] ?? '',
    'book' => $_SESSION['tracker_data']['bookReading'] ?? ''
];

$active_metrics = 0;
$completed_metrics = 0;
$current_status = $_SESSION['checklist_status'] ?? [];

foreach ($targets as $key => $val) {
    if (trim($val) !== '') {
        $active_metrics++;
        if (in_array($key, $current_status)) {
            $completed_metrics++;
        }
    }
}

$score_pct = ($active_metrics > 0) ? round(($completed_metrics / $active_metrics) * 100) : 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tracking Dashboard</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        :root {
            --bg-gradient: linear-gradient(135deg, #0f172a 0%, #1e1b4b 100%);
            --glass-bg: rgba(255, 255, 255, 0.07);
            --glass-border: rgba(255, 255, 255, 0.08);
            --text-primary: #f8fafc;
            --text-secondary: #94a3b8;
        }

        body {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            background: var(--bg-gradient);
            color: var(--text-primary);
            min-height: 100vh;
            padding: 40px 20px;
            margin: 0;
            box-sizing: border-box;
        }

        .summary-container {
            max-width: 900px;
            margin: 0 auto;
            background: rgba(30, 41, 59, 0.4);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            padding: 40px;
            border-radius: 24px;
            border: 1px solid var(--glass-border);
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.3);
        }

        h1 { margin-top: 0; color: #ffffff; font-size: 30px; font-weight: 700; text-align: center; margin-bottom: 35px; letter-spacing: -0.5px;}
        
        .score-banner {
            background: linear-gradient(135deg, rgba(30, 41, 59, 0.8) 0%, rgba(15, 23, 42, 0.8) 100%);
            border: 1px solid var(--glass-border);
            padding: 30px;
            border-radius: 16px;
            text-align: center;
            margin-bottom: 35px;
        }
        .score-banner h3 { margin: 0; font-size: 14px; color: var(--text-secondary); text-transform: uppercase; letter-spacing: 1.5px; font-weight: 600; }
        .score-banner h2 { margin: 12px 0 6px 0; font-size: 48px; font-weight: 800; color: #10b981;}

        .dashboard-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 25px;
            margin-bottom: 30px;
        }
        @media (max-width: 768px) {
            .dashboard-grid { grid-template-columns: 1fr; }
        }
        
        .card-panel {
            background: var(--glass-bg);
            border: 1px solid var(--glass-border);
            border-radius: 16px;
            padding: 24px;
        }
        .card-panel.p-border { border-left: 4px solid #3b82f6; }
        .card-panel.m-border { border-left: 4px solid #10b981; }
        
        h2 { margin-top: 0; font-size: 18px; margin-bottom: 20px; color: #ffffff; font-weight: 600; }
        
        .interactive-row {
            display: flex;
            align-items: center;
            padding: 14px 12px;
            background: rgba(15, 23, 42, 0.3);
            border: 1px solid var(--glass-border);
            border-radius: 10px;
            margin-bottom: 12px;
            cursor: pointer;
            transition: all 0.2s ease;
        }
        .interactive-row:hover {
            background: rgba(255, 255, 255, 0.03);
            border-color: rgba(255, 255, 255, 0.15);
        }
        .interactive-row input[type="checkbox"] {
            width: 18px;
            height: 18px;
            margin-right: 14px;
            accent-color: #6366f1;
            cursor: pointer;
        }
        .interactive-row label {
            cursor: pointer;
            font-size: 14px;
            color: #cbd5e1;
            flex-grow: 1;
            font-weight: 500;
        }
        .interactive-row input[type="checkbox"]:checked + label {
            color: #94a3b8;
            text-decoration: line-through;
        }

        .empty-notify {
            font-size: 14px;
            color: var(--text-secondary);
            font-style: italic;
            padding: 10px 0;
        }
        
        .chart-box {
            margin-top: 25px;
            padding: 24px;
            background: rgba(15, 23, 42, 0.4);
            border-radius: 16px;
            border: 1px solid var(--glass-border);
        }
        
        .action-footer {
            display: flex;
            gap: 20px;
            justify-content: center;
            margin-top: 35px;
        }
        .btn-action {
            display: inline-block;
            padding: 14px 28px;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 600;
            font-size: 15px;
            transition: all 0.2s ease;
            cursor: pointer;
            font-family: inherit;
        }
        .btn-action.save {
            background: linear-gradient(90deg, #10b981 0%, #059669 100%);
            color: white;
            border: none;
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.2);
        }
        .btn-action.back {
            background: linear-gradient(90deg, #ef4444 0%, #dc2626 100%);
            color: #ffffff;
            border: none;
        }
    </style>
</head>
<body>

<div class="summary-container">
    <h1>📊 Execution Tracking & Consistency</h1>

    <!-- Performance Summary Banner -->
    <div class="score-banner">
        <h3>Today's Adherence Completion Score</h3>
        <h2><?php echo $score_pct; ?>% Completed</h2>
        <p style="margin: 8px 0 0 0; font-size: 14px; color: var(--text-secondary);">
            Checked off <?php echo $completed_metrics; ?> of your <?php echo $active_metrics; ?> active planned targets.
        </p>
    </div>

    <form action="today.php" method="POST">
        <input type="hidden" name="is_submitting_checklist" value="1">
        
        <div class="dashboard-grid">
            <!-- Physical Execution Panel -->
            <div class="card-panel p-border">
                <h2>💪 Physical Routine Check</h2>
                
                <?php if(trim($targets['food']) !== ''): ?>
                <div class="interactive-row">
                    <input type="checkbox" id="chk_food" name="checked_tasks[]" value="food" <?php echo in_array('food', $current_status)?'checked':''; ?>>
                    <label for="chk_food">Ate: <strong><?php echo htmlspecialchars($targets['food']); ?></strong></label>
                </div>
                <?php endif; ?>

                <?php if(trim($targets['water']) !== ''): ?>
                <div class="interactive-row">
                    <input type="checkbox" id="chk_water" name="checked_tasks[]" value="water" <?php echo in_array('water', $current_status)?'checked':''; ?>>
                    <label for="chk_water">Drank: <strong><?php echo htmlspecialchars($targets['water']); ?> Liters</strong></label>
                </div>
                <?php endif; ?>

                <?php if(trim($targets['exercise']) !== ''): ?>
                <div class="interactive-row">
                    <input type="checkbox" id="chk_exercise" name="checked_tasks[]" value="exercise" <?php echo in_array('exercise', $current_status)?'checked':''; ?>>
                    <label for="chk_exercise">Exercised: <strong><?php echo htmlspecialchars($targets['exercise']); ?> Mins</strong></label>
                </div>
                <?php endif; ?>

                <?php if(trim($targets['walking']) !== ''): ?>
                <div class="interactive-row">
                    <input type="checkbox" id="chk_walking" name="checked_tasks[]" value="walking" <?php echo in_array('walking', $current_status)?'checked':''; ?>>
                    <label for="chk_walking">Walked: <strong><?php echo htmlspecialchars($targets['walking']); ?></strong></label>
                </div>
                <?php endif; ?>

                <?php if ($active_metrics == 0 || (trim($targets['food'])==='' && trim($targets['water'])==='' && trim($targets['exercise'])==='' && trim($targets['walking'])==='')): ?>
                    <p class="empty-notify">No physical goals configured for today.</p>
                <?php endif; ?>
            </div>

            <!-- Mental Execution Panel -->
            <div class="card-panel m-border">
                <h2>🧠 Mental Routine Check</h2>
                
                <?php if(trim($targets['yoga']) !== ''): ?>
                <div class="interactive-row">
                    <input type="checkbox" id="chk_yoga" name="checked_tasks[]" value="yoga" <?php echo in_array('yoga', $current_status)?'checked':''; ?>>
                    <label for="chk_yoga">Yoga: <strong><?php echo htmlspecialchars($targets['yoga']); ?> Mins</strong></label>
                </div>
                <?php endif; ?>

                <?php if(trim($targets['meditation']) !== ''): ?>
                <div class="interactive-row">
                    <input type="checkbox" id="chk_meditation" name="checked_tasks[]" value="meditation" <?php echo in_array('meditation', $current_status)?'checked':''; ?>>
                    <label for="chk_meditation">Meditation: <strong><?php echo htmlspecialchars($targets['meditation']); ?> Mins</strong></label>
                </div>
                <?php endif; ?>

                <?php if(trim($targets['nature']) !== ''): ?>
                <div class="interactive-row">
                    <input type="checkbox" id="chk_nature" name="checked_tasks[]" value="nature" <?php echo in_array('nature', $current_status)?'checked':''; ?>>
                    <label for="chk_nature">Nature Time: <strong><?php echo htmlspecialchars($targets['nature']); ?></strong></label>
                </div>
                <?php endif; ?>

                <?php if(trim($targets['journal']) !== ''): ?>
                <div class="interactive-row">
                    <input type="checkbox" id="chk_journal" name="checked_tasks[]" value="journal" <?php echo in_array('journal', $current_status)?'checked':''; ?>>
                    <label for="chk_journal">Journaled: <strong><?php echo htmlspecialchars($targets['journal']); ?></strong></label>
                </div>
                <?php endif; ?>

                <?php if(trim($targets['gratitude']) !== ''): ?>
                <div class="interactive-row">
                    <input type="checkbox" id="chk_gratitude" name="checked_tasks[]" value="gratitude" <?php echo in_array('gratitude', $current_status)?'checked':''; ?>>
                    <label for="chk_gratitude">Gratitude Focus: <strong><?php echo htmlspecialchars($targets['gratitude']); ?></strong></label>
                </div>
                <?php endif; ?>

                <?php if(trim($targets['book']) !== ''): ?>
                <div class="interactive-row">
                    <input type="checkbox" id="chk_book" name="checked_tasks[]" value="book" <?php echo in_array('book', $current_status)?'checked':''; ?>>
                    <label for="chk_book">Read: <strong><?php echo htmlspecialchars($targets['book']); ?></strong></label>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <div class="action-footer">
            <a href="index.php" class="btn-action back">← Clear & Start New Day</a>
            <button type="submit" class="btn-action save">Apply & Lock Progress</button>
        </div>
    </form>

    <!-- Analytics Graph Display -->
    <div class="chart-box">
        <h3 style="margin-top:0; color:#ffffff; font-size:16px; font-weight: 600; margin-bottom: 20px;">Habit Adherence Trend Line (%)</h3>
        <div style="position: relative; height:280px; width:100%;">
            <canvas id="habitChart"></canvas>
        </div>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", () => {
        const incomingScore = <?php echo $score_pct; ?>;
        const isChecklistUpdate = <?php echo (isset($_POST['is_submitting_checklist'])) ? "true" : "false"; ?>;

        let localHistory = JSON.parse(localStorage.getItem("routineHistoryLog")) || [];
        const todayLabel = new Date().toLocaleDateString('en-US', {month:'short', day:'numeric'});

        if (isChecklistUpdate) {
            if (localHistory.length > 0 && localHistory[localHistory.length - 1].date === todayLabel) {
                localHistory[localHistory.length - 1].score = incomingScore; 
            } else {
                localHistory.push({ date: todayLabel, score: incomingScore });
            }
            if (localHistory.length > 7) localHistory.shift();
            localStorage.setItem("routineHistoryLog", JSON.stringify(localHistory));
        }

        if (localHistory.length === 0) {
            localHistory = [
                {date: "Mon", score: 40},
                {date: "Tue", score: 75},
                {date: "Wed", score: 60},
                {date: todayLabel, score: incomingScore}
            ];
        }

        const ctx = document.getElementById('habitChart').getContext('2d');
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: localHistory.map(item => item.date),
                datasets: [{
                    label: 'Adherence Completion Score',
                    data: localHistory.map(item => item.score),
                    borderColor: '#10b981',
                    backgroundColor: 'rgba(16, 185, 129, 0.06)',
                    borderWidth: 3,
                    tension: 0.3,
                    fill: true,
                    pointBackgroundColor: '#6366f1',
                    pointBorderColor: '#ffffff',
                    pointBorderWidth: 2,
                    pointRadius: 6,
                    pointHoverRadius: 8
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    x: {
                        grid: { display: false },
                        ticks: { color: '#94a3b8' }
                    },
                    y: {
                        min: 0,
                        max: 100,
                        grid: { color: 'rgba(255, 255, 255, 0.05)' },
                        ticks: { 
                            color: '#94a3b8',
                            callback: value => value + '%' 
                        }
                    }
                }
            }
        });
    });
</script>

</body>
</html>