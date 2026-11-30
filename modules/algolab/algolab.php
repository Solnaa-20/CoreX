<?php
session_start();

$authPath = __DIR__ . '/../../config/auth.php';
if (file_exists($authPath)) {
    require_once $authPath;
} else {
    if (!isset($_SESSION['user_id'])) {
        $_SESSION['user_id'] = 3;
        $_SESSION['user_name'] = 'Maame Aba (Local Dev)';
        $_SESSION['role'] = 'student';
    }
}

$currentUserId = (int)($_SESSION['user_id'] ?? 0);
$currentUserName = htmlspecialchars($_SESSION['user_name'] ?? 'Student', ENT_QUOTES, 'UTF-8');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AlgoLab | CoreX – Interactive Technology Workshop</title>
    <link rel="stylesheet" href="algolab.css">
</head>
<body>
    <header class="algolab-header">
        <div class="algolab-brand">
            <h1>CoreX <span>/ AlgoLab</span></h1>
            <p>Algorithm Visualisation Studio — Explore. Experiment. Engineer.</p>
        </div>
        <nav class="algolab-nav">
            <a href="../../core/dashboard.php" class="btn btn-secondary">Dashboard</a>
            <a href="../challenges/challenges.php?lab=algorithm" class="btn btn-secondary">Challenge Arena</a>
            <span class="user-badge">User: <?php echo $currentUserName; ?></span>
        </nav>
    </header>

    <main class="algolab-container">
        <aside class="algolab-controls">
            <section class="panel-card">
                <h2>1. Algorithm & Dataset</h2>
                
                <div class="form-group">
                    <label for="algorithmSelect">Select Algorithm</label>
                    <select id="algorithmSelect">
                        <optgroup label="Sorting Algorithms">
                            <option value="bubble_sort">Bubble Sort</option>
                            <option value="selection_sort">Selection Sort</option>
                        </optgroup>
                        <optgroup label="Searching Algorithms">
                            <option value="linear_search">Linear Search</option>
                            <option value="binary_search">Binary Search (Requires Sorted Input)</option>
                        </optgroup>
                    </select>
                </div>

                <div class="form-group">
                    <label for="datasetInput">Dataset (Comma-separated numbers)</label>
                    <input type="text" id="datasetInput" value="42, 17, 89, 5, 63, 28, 91, 12" placeholder="e.g., 15, 3, 27, 8, 42">
                    <div class="inline-actions">
                        <button type="button" id="btnRandomDataset" class="btn btn-outline">Randomize (10)</button>
                        <button type="button" id="btnSortDataset" class="btn btn-outline">Sort Input</button>
                    </div>
                </div>

                <div class="form-group hidden" id="searchTargetGroup">
                    <label for="targetInput">Search Target Value</label>
                    <input type="number" id="targetInput" value="63" placeholder="Enter target number">
                </div>

                <div id="validationBanner" class="alert hidden" role="alert"></div>
            </section>

            <section class="panel-card">
                <h2>2. Playback Controls</h2>
                <div class="playback-buttons">
                    <button type="button" id="btnStart" class="btn btn-primary">Start</button>
                    <button type="button" id="btnPause" class="btn btn-warning" disabled>Pause</button>
                    <button type="button" id="btnResume" class="btn btn-success" disabled>Resume</button>
                    <button type="button" id="btnRestart" class="btn btn-secondary">Restart</button>
                </div>

                <div class="form-group speed-control">
                    <label for="speedRange">Animation Speed: <span id="speedLabel">1.0x (500ms)</span></label>
                    <input type="range" id="speedRange" min="100" max="1500" step="100" value="500">
                    <div class="speed-hints">
                        <span>Fast (100ms)</span>
                        <span>Slow (1500ms)</span>
                    </div>
                </div>
            </section>

            <section class="panel-card">
                <h2>3. Save & Load Experiment</h2>
                <div class="form-group">
                    <label for="experimentTitle">Experiment Title</label>
                    <input type="text" id="experimentTitle" placeholder="e.g., Bubble Sort Reverse Array">
                </div>
                <button type="button" id="btnSaveExperiment" class="btn btn-primary full-width">Save Experiment</button>
                <div id="saveStatus" class="status-text"></div>

                <div class="saved-list-wrapper">
                    <h3>Saved AlgoLab Experiments</h3>
                    <ul id="savedExperimentsList" class="saved-list">
                        <li class="muted">Loading saved experiments...</li>
                    </ul>
                </div>
            </section>
        </aside>

        <section class="algolab-workspace">
            <div class="metrics-bar">
                <div class="metric-box">
                    <span class="metric-label">Comparisons</span>
                    <span class="metric-value" id="metricComparisons">0</span>
                </div>
                <div class="metric-box">
                    <span class="metric-label">Swaps / Shifts</span>
                    <span class="metric-value" id="metricSwaps">0</span>
                </div>
                <div class="metric-box">
                    <span class="metric-label">Array Accesses</span>
                    <span class="metric-value" id="metricAccesses">0</span>
                </div>
                <div class="metric-box">
                    <span class="metric-label">Est. JS Execution Time*</span>
                    <span class="metric-value" id="metricExecTime">0.00 ms</span>
                </div>
            </div>

            <div class="visualiser-stage">
                <div class="legend">
                    <span><i class="dot dot-default"></i> Unsorted / Active</span>
                    <span><i class="dot dot-compare"></i> Comparing</span>
                    <span><i class="dot dot-swap"></i> Swapping / Midpoint</span>
                    <span><i class="dot dot-sorted"></i> Sorted / Found</span>
                    <span><i class="dot dot-discarded"></i> Eliminated Range</span>
                </div>

                <div id="barsContainer" class="bars-container" aria-label="Algorithm visualisation bars"></div>
                <div id="stepCommentary" class="step-commentary">Select an algorithm and click Start to begin visualisation.</div>
            </div>

            <div class="panel-card challenge-box">
                <div class="challenge-header">
                    <h2>Challenge Verification Payload</h2>
                    <span class="badge">Ready for Challenge Arena</span>
                </div>
                <p class="small-note">Use this result payload when verifying an AlgoLab challenge in Challenge Arena, or submit directly against a Challenge ID.</p>
                <div class="challenge-submit-row">
                    <input type="number" id="challengeIdInput" placeholder="Challenge ID (e.g., 4)" min="1">
                    <button type="button" id="btnVerifyChallenge" class="btn btn-primary">Generate Challenge Result</button>
                </div>
                <pre id="challengePayloadPreview" class="code-preview">{ "status": "Run an algorithm to generate challenge result data." }</pre>
                <p class="footnote">*Execution time is an approximate browser measurement of the pure algorithm trace generation and varies by device and browser.</p>
            </div>
        </section>
    </main>

    <script>
        window.COREX_USER_ID = <?php echo json_encode($currentUserId); ?>;
    </script>
    <script src="algolab.js"></script>
</body>
</html>