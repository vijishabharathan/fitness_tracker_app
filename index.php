<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Automatically reset and clear out everything when arriving or returning fresh to index
$_SESSION['tracker_data'] = [];
$_SESSION['checklist_status'] = [];

$defaults = [
    'foodIntake' => '', 'waterLiters' => '', 'exerciseMinutes' => '', 'walkingSteps' => '',
    'yogaMinutes' => '', 'meditationMinutes' => '', 'natureTime' => '', 'journalWriting' => '',
    'gratitudeFocus' => '', 'bookReading' => ''
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fitness Planner</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-gradient: linear-gradient(135deg, #0f172a 0%, #1e1b4b 100%);
            --glass-bg: rgba(255, 255, 255, 0.07);
            --glass-border: rgba(255, 255, 255, 0.08);
            --text-primary: #f8fafc;
            --text-secondary: #94a3b8;
            --accent-physical: #3b82f6;
            --accent-mental: #10b981;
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

        .app-container {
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

        h1 { 
            margin-top: 0; 
            color: #ffffff; 
            font-size: 32px; 
            font-weight: 700; 
            text-align: center;
            letter-spacing: -0.5px;
        }
        p.subtitle { text-align: center; color: var(--text-secondary); margin-bottom: 40px; font-size: 16px; }
        
        .section-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
            margin-bottom: 40px;
        }
        @media (max-width: 768px) {
            .section-grid { grid-template-columns: 1fr; }
        }
        
        .fitness-section {
            background: var(--glass-bg);
            padding: 28px;
            border-radius: 16px;
            border: 1px solid var(--glass-border);
            border-top: 4px solid var(--accent-physical);
        }
        .fitness-section.mental {
            border-top-color: var(--accent-mental);
        }
        
        h2 { margin-top: 0; font-size: 20px; color: #ffffff; margin-bottom: 24px; display: flex; align-items: center; gap: 8px; }
        
        .form-group { margin-bottom: 22px; }
        label { display: block; margin-bottom: 8px; font-weight: 500; font-size: 14px; color: #cbd5e1; }
        
        input[type="text"], input[type="number"] {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid var(--glass-border);
            border-radius: 10px;
            box-sizing: border-box;
            font-size: 14px;
            background: rgba(15, 23, 42, 0.6);
            color: #ffffff;
            transition: all 0.2s ease;
            font-family: inherit;
        }
        input[type="text"]:focus, input[type="number"]:focus {
            outline: none;
            border-color: #6366f1;
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.2);
        }
        
        .action-bar {
            display: flex;
            gap: 20px;
        }
        .btn-submit {
            background: linear-gradient(90deg, #4f46e5 0%, #6366f1 100%);
            color: #ffffff;
            padding: 16px;
            border: none;
            border-radius: 12px;
            font-weight: 600;
            cursor: pointer;
            flex-grow: 2;
            font-size: 16px;
            box-shadow: 0 4px 12px rgba(79, 70, 229, 0.3);
            transition: all 0.2s ease;
            font-family: inherit;
        }
        .btn-submit:hover { 
            transform: translateY(-1px);
            box-shadow: 0 6px 20px rgba(79, 70, 229, 0.4);
        }

        .btn-reset {
            background: linear-gradient(90deg, #ef4444 0%, #dc2626 100%);
            color: white;
            padding: 16px 24px;
            border: none;
            border-radius: 12px;
            font-weight: 600;
            cursor: pointer;
            font-size: 16px;
            box-shadow: 0 4px 12px rgba(239, 68, 68, 0.2);
            transition: all 0.2s ease;
            font-family: inherit;
        }
        .btn-reset:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 20px rgba(239, 68, 68, 0.3);
        }
    </style>
</head>
<body>

<div class="app-container">
    <h1>🌅 Fitness Tracker & Planner</h1>
    <p class="subtitle">Set fresh targets and intentions below.</p>
    
    <form action="today.php" method="POST">
        <div class="section-grid">
            
            <!-- PHYSICAL FITNESS -->
            <div class="fitness-section">
                <h2>💪 Physical Targets</h2>
                
                <div class="form-group">
                    <label for="foodIntake">Intake of Food Plan:</label>
                    <input type="text" id="foodIntake" name="foodIntake" value="" placeholder="e.g., Clean keto, salad, high protein">
                </div>
                
                <div class="form-group">
                    <label for="waterLiters">Water Target (Liters):</label>
                    <input type="number" id="waterLiters" name="waterLiters" step="0.1" value="" placeholder="e.g., 3.0">
                </div>
                
                <div class="form-group">
                    <label for="exerciseMinutes">Exercise Target (Minutes):</label>
                    <input type="number" id="exerciseMinutes" name="exerciseMinutes" value="" placeholder="e.g., 45">
                </div>
                
                <div class="form-group">
                    <label for="walkingSteps">Walking Goal:</label>
                    <input type="text" id="walkingSteps" name="walkingSteps" value="" placeholder="e.g., 10k steps">
                </div>
            </div>
            
            <!-- MENTAL FITNESS -->
            <div class="fitness-section mental">
                <h2>🧠 Mental Targets</h2>
                
                <div class="form-group">
                    <label for="yogaMinutes">Yoga Target (Minutes):</label>
                    <input type="number" id="yogaMinutes" name="yogaMinutes" value="" placeholder="e.g., 20">
                </div>
                
                <div class="form-group">
                    <label for="meditationMinutes">Meditation Target (Minutes):</label>
                    <input type="number" id="meditationMinutes" name="meditationMinutes" value="" placeholder="e.g., 15">
                </div>
                
                <div class="form-group">
                    <label for="natureTime">Nature Connection Plan:</label>
                    <input type="text" id="natureTime" name="natureTime" value="" placeholder="e.g., 20 mins evening walk">
                </div>
                
                <div class="form-group">
                    <label for="journalWriting">Journaling Intention:</label>
                    <input type="text" id="journalWriting" name="journalWriting" value="" placeholder="e.g., Today's positive highlights">
                </div>

                <div class="form-group">
                    <label for="gratitudeFocus">Gratitude Focus:</label>
                    <input type="text" id="gratitudeFocus" name="gratitudeFocus" value="" placeholder="e.g., Write 10 gratitudes">
                </div>

                <div class="form-group">
                    <label for="bookReading">Reading Plan:</label>
                    <input type="text" id="bookReading" name="bookReading" value="" placeholder="e.g., 15 pages of philosophy">
                </div>
            </div>
            
        </div>
        
        <div class="action-bar">
            <button type="button" class="btn-reset" onclick="window.location.reload();">Reset Everything</button>
            <button type="submit" class="btn-submit">Initialize Tracking Dashboard</button>
        </div>
    </form>
</div>

</body>
</html>