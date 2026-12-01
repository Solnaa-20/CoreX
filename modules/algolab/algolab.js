document.addEventListener('DOMContentLoaded', () => {
    const algorithmSelect = document.getElementById('algorithmSelect');
    const datasetInput = document.getElementById('datasetInput');
    const targetInput = document.getElementById('targetInput');
    const searchTargetGroup = document.getElementById('searchTargetGroup');
    const validationBanner = document.getElementById('validationBanner');

    const btnRandomDataset = document.getElementById('btnRandomDataset');
    const btnSortDataset = document.getElementById('btnSortDataset');
    const btnStart = document.getElementById('btnStart');
    const btnPause = document.getElementById('btnPause');
    const btnResume = document.getElementById('btnResume');
    const btnRestart = document.getElementById('btnRestart');
    const speedRange = document.getElementById('speedRange');
    const speedLabel = document.getElementById('speedLabel');

    const barsContainer = document.getElementById('barsContainer');
    const stepCommentary = document.getElementById('stepCommentary');

    const metricComparisons = document.getElementById('metricComparisons');
    const metricSwaps = document.getElementById('metricSwaps');
    const metricAccesses = document.getElementById('metricAccesses');
    const metricExecTime = document.getElementById('metricExecTime');

    const experimentTitle = document.getElementById('experimentTitle');
    const btnSaveExperiment = document.getElementById('btnSaveExperiment');
    const saveStatus = document.getElementById('saveStatus');
    const savedExperimentsList = document.getElementById('savedExperimentsList');

    const challengeIdInput = document.getElementById('challengeIdInput');
    const btnVerifyChallenge = document.getElementById('btnVerifyChallenge');
    const challengePayloadPreview = document.getElementById('challengePayloadPreview');

    let animationSteps = [];
    let currentStepIndex = 0;
    let animationTimer = null;
    let isPaused = false;
    let isRunning = false;
    let animationDelay = parseInt(speedRange.value, 10);
    let lastExecutionResult = null;

    function parseDataset(rawText) {
        const trimmed = rawText.trim();
        if (!trimmed) {
            return { valid: false, error: 'Dataset cannot be empty. Enter at least 1 number.' };
        }
        const parts = trimmed.split(',').map(item => item.trim()).filter(item => item !== '');
        if (parts.length === 0) {
            return { valid: false, error: 'Dataset cannot be empty.' };
        }
        if (parts.length > 30) {
            return { valid: false, error: 'Please enter at most 30 numbers for clear visualisation.' };
        }

        const numbers = [];
        for (const part of parts) {
            const num = Number(part);
            if (Number.isNaN(num) || !Number.isFinite(num)) {
                return { valid: false, error: `Invalid number "${part}". Use comma-separated numeric values.` };
            }
            numbers.push(num);
        }
        return { valid: true, data: numbers };
    }

    function isSortedAscending(arr) {
        for (let i = 1; i < arr.length; i++) {
            if (arr[i] < arr[i - 1]) return false;
        }
        return true;
    }

    function showError(msg) {
        validationBanner.textContent = msg;
        validationBanner.classList.remove('hidden');
    }

    function clearError() {
        validationBanner.textContent = '';
        validationBanner.classList.add('hidden');
    }

    function renderBars(array, highlights = {}) {
        barsContainer.innerHTML = '';
        if (!array || array.length === 0) return;

        const maxVal = Math.max(...array.map(v => Math.abs(v)), 1);

        array.forEach((value, idx) => {
            const wrapper = document.createElement('div');
            wrapper.className = 'bar-wrapper';

            const bar = document.createElement('div');
            bar.className = 'bar';
            const heightPercent = Math.max(15, Math.round((Math.abs(value) / maxVal) * 90));
            bar.style.height = `${heightPercent}%`;
            bar.textContent = value;

            if (highlights.sorted && highlights.sorted.includes(idx)) {
                bar.classList.add('sorted');
            }
            if (highlights.discarded && highlights.discarded.includes(idx)) {
                bar.classList.add('discarded');
            }
            if (highlights.compare && highlights.compare.includes(idx)) {
                bar.classList.add('compare');
            }
            if (highlights.swap && highlights.swap.includes(idx)) {
                bar.classList.add('swap');
            }

            const indexTag = document.createElement('span');
            indexTag.className = 'bar-index';
            indexTag.textContent = `[${idx}]`;

            wrapper.appendChild(bar);
            wrapper.appendChild(indexTag);
            barsContainer.appendChild(wrapper);
        });
    }

    function updateMetrics(step) {
        metricComparisons.textContent = step.comparisons;
        metricSwaps.textContent = step.swaps;
        metricAccesses.textContent = step.accesses;
    }

    function generateBubbleSortSteps(inputArr) {
        const arr = [...inputArr];
        const steps = [];
        const sortedIndices = [];
        let comparisons = 0;
        let swaps = 0;
        let accesses = 0;
        const n = arr.length;

        steps.push({
            array: [...arr],
            highlights: { sorted: [] },
            comparisons, swaps, accesses,
            message: `Starting Bubble Sort on ${n} element(s).`
        });

        for (let i = 0; i < n - 1; i++) {
            let swappedInPass = false;
            for (let j = 0; j < n - i - 1; j++) {
                comparisons++;
                accesses += 2;
                steps.push({
                    array: [...arr],
                    highlights: { compare: [j, j + 1], sorted: [...sortedIndices] },
                    comparisons, swaps, accesses,
                    message: `Comparing index [${j}] (${arr[j]}) and index [${j + 1}] (${arr[j + 1]}).`
                });

                if (arr[j] > arr[j + 1]) {
                    [arr[j], arr[j + 1]] = [arr[j + 1], arr[j]];
                    swaps++;
                    accesses += 4;
                    swappedInPass = true;
                    steps.push({
                        array: [...arr],
                        highlights: { swap: [j, j + 1], sorted: [...sortedIndices] },
                        comparisons, swaps, accesses,
                        message: `Swapped ${arr[j + 1]} and ${arr[j]} because ${arr[j + 1]} > ${arr[j]}.`
                    });
                }
            }
            sortedIndices.push(n - i - 1);
            if (!swappedInPass) {
                for (let k = 0; k < n - i - 1; k++) {
                    if (!sortedIndices.includes(k)) sortedIndices.push(k);
                }
                steps.push({
                    array: [...arr],
                    highlights: { sorted: [...sortedIndices] },
                    comparisons, swaps, accesses,
                    message: `No swaps in this pass — array is already sorted early!`
                });
                return { steps, finalArray: arr, foundIndex: null, comparisons, swaps, accesses };
            }
        }

        if (!sortedIndices.includes(0) && n > 0) sortedIndices.push(0);
        steps.push({
            array: [...arr],
            highlights: { sorted: [...sortedIndices] },
            comparisons, swaps, accesses,
            message: `Bubble Sort complete! Final sorted array: [${arr.join(', ')}].`
        });

        return { steps, finalArray: arr, foundIndex: null, comparisons, swaps, accesses };
    }

    function generateSelectionSortSteps(inputArr) {
        const arr = [...inputArr];
        const steps = [];
        const sortedIndices = [];
        let comparisons = 0;
        let swaps = 0;
        let accesses = 0;
        const n = arr.length;

        steps.push({
            array: [...arr],
            highlights: { sorted: [] },
            comparisons, swaps, accesses,
            message: `Starting Selection Sort on ${n} element(s).`
        });

        for (let i = 0; i < n - 1; i++) {
            let minIdx = i;
            for (let j = i + 1; j < n; j++) {
                comparisons++;
                accesses += 2;
                steps.push({
                    array: [...arr],
                    highlights: { compare: [minIdx, j], sorted: [...sortedIndices] },
                    comparisons, swaps, accesses,
                    message: `Current minimum is ${arr[minIdx]} at [${minIdx}]. Comparing with ${arr[j]} at [${j}].`
                });

                if (arr[j] < arr[minIdx]) {
                    minIdx = j;
                }
            }

            if (minIdx !== i) {
                [arr[i], arr[minIdx]] = [arr[minIdx], arr[i]];
                swaps++;
                accesses += 4;
                steps.push({
                    array: [...arr],
                    highlights: { swap: [i, minIdx], sorted: [...sortedIndices] },
                    comparisons, swaps, accesses,
                    message: `Placed smallest unsorted value ${arr[i]} into position [${i}].`
                });
            }
            sortedIndices.push(i);
        }

        if (n > 0 && !sortedIndices.includes(n - 1)) sortedIndices.push(n - 1);
        steps.push({
            array: [...arr],
            highlights: { sorted: [...sortedIndices] },
            comparisons, swaps, accesses,
            message: `Selection Sort complete! Final sorted array: [${arr.join(', ')}].`
        });

        return { steps, finalArray: arr, foundIndex: null, comparisons, swaps, accesses };
    }

    function generateLinearSearchSteps(inputArr, target) {
        const arr = [...inputArr];
        const steps = [];
        let comparisons = 0;
        const swaps = 0;
        let accesses = 0;
        let foundIndex = -1;

        steps.push({
            array: [...arr],
            highlights: {},
            comparisons, swaps, accesses,
            message: `Starting Linear Search for target value ${target}.`
        });

        for (let i = 0; i < arr.length; i++) {
            comparisons++;
            accesses++;
            if (arr[i] === target) {
                foundIndex = i;
                steps.push({
                    array: [...arr],
                    highlights: { sorted: [i] },
                    comparisons, swaps, accesses,
                    message: `Target ${target} found at index [${i}] after ${comparisons} comparison(s)!`
                });
                return { steps, finalArray: arr, foundIndex, comparisons, swaps, accesses };
            } else {
                steps.push({
                    array: [...arr],
                    highlights: { compare: [i] },
                    comparisons, swaps, accesses,
                    message: `Checked index [${i}] (${arr[i]}) != ${target}. Moving to next element.`
                });
            }
        }

        steps.push({
            array: [...arr],
            highlights: { discarded: arr.map((_, idx) => idx) },
            comparisons, swaps, accesses,
            message: `Target ${target} was not found in the dataset.`
        });

        return { steps, finalArray: arr, foundIndex: -1, comparisons, swaps, accesses };
    }

    function generateBinarySearchSteps(inputArr, target) {
        const arr = [...inputArr];
        const steps = [];
        let comparisons = 0;
        const swaps = 0;
        let accesses = 0;
        let low = 0;
        let high = arr.length - 1;
        let foundIndex = -1;

        steps.push({
            array: [...arr],
            highlights: {},
            comparisons, swaps, accesses,
            message: `Starting Binary Search for target ${target} across indices [0..${high}].`
        });

        while (low <= high) {
            const mid = Math.floor((low + high) / 2);
            const discarded = [];
            for (let k = 0; k < arr.length; k++) {
                if (k < low || k > high) discarded.push(k);
            }

            comparisons++;
            accesses++;
            steps.push({
                array: [...arr],
                highlights: { swap: [mid], compare: [low, high], discarded },
                comparisons, swaps, accesses,
                message: `Range [${low}..${high}]: Checking midpoint index [${mid}] with value ${arr[mid]}.`
            });

            if (arr[mid] === target) {
                foundIndex = mid;
                steps.push({
                    array: [...arr],
                    highlights: { sorted: [mid], discarded },
                    comparisons, swaps, accesses,
                    message: `Target ${target} found at index [${mid}]!`
                });
                return { steps, finalArray: arr, foundIndex, comparisons, swaps, accesses };
            } else if (arr[mid] < target) {
                low = mid + 1;
            } else {
                high = mid - 1;
            }
        }

        steps.push({
            array: [...arr],
            highlights: { discarded: arr.map((_, idx) => idx) },
            comparisons, swaps, accesses,
            message: `Search range exhausted. Target ${target} is not in the dataset.`
        });

        return { steps, finalArray: arr, foundIndex: -1, comparisons, swaps, accesses };
    }

    function stopTimer() {
        if (animationTimer) {
            clearInterval(animationTimer);
            animationTimer = null;
        }
    }

    function updatePlaybackButtons() {
        btnStart.disabled = isRunning && !isPaused;
        btnPause.disabled = !isRunning || isPaused;
        btnResume.disabled = !isPaused;
    }

    function playSteps() {
        stopTimer();
        isRunning = true;
        isPaused = false;
        updatePlaybackButtons();

        animationTimer = setInterval(() => {
            if (currentStepIndex >= animationSteps.length) {
                stopTimer();
                isRunning = false;
                isPaused = false;
                updatePlaybackButtons();
                return;
            }
            const step = animationSteps[currentStepIndex];
            renderBars(step.array, step.highlights);
            updateMetrics(step);
            stepCommentary.textContent = `Step ${currentStepIndex + 1}/${animationSteps.length}: ${step.message}`;
            currentStepIndex++;
        }, animationDelay);
    }

    function prepareAndStart() {
        clearError();
        stopTimer();

        const parsed = parseDataset(datasetInput.value);
        if (!parsed.valid) {
            showError(parsed.error);
            return;
        }

        const algorithm = algorithmSelect.value;
        const dataset = parsed.data;
        let targetValue = null;

        if (algorithm === 'linear_search' || algorithm === 'binary_search') {
            if (targetInput.value.trim() === '' || Number.isNaN(Number(targetInput.value))) {
                showError('Please enter a valid numeric search target.');
                return;
            }
            targetValue = Number(targetInput.value);
        }

        if (algorithm === 'binary_search' && !isSortedAscending(dataset)) {
            showError('Binary Search requires a dataset sorted in ascending order. Click "Sort Input" first.');
            return;
        }

        const t0 = performance.now();
        let trace;
        if (algorithm === 'bubble_sort') {
            trace = generateBubbleSortSteps(dataset);
        } else if (algorithm === 'selection_sort') {
            trace = generateSelectionSortSteps(dataset);
        } else if (algorithm === 'linear_search') {
            trace = generateLinearSearchSteps(dataset, targetValue);
        } else {
            trace = generateBinarySearchSteps(dataset, targetValue);
        }
        const t1 = performance.now();
        const execMs = (t1 - t0).toFixed(3);
        metricExecTime.textContent = `${execMs} ms`;

        animationSteps = trace.steps;
        currentStepIndex = 0;

        lastExecutionResult = {
            algorithm,
            input_dataset: dataset,
            target_value: targetValue,
            final_dataset: trace.finalArray,
            found_index: trace.foundIndex,
            comparisons: trace.comparisons,
            swaps: trace.swaps,
            accesses: trace.accesses,
            estimated_time_ms: Number(execMs)
        };

        playSteps();
    }

    algorithmSelect.addEventListener('change', () => {
        clearError();
        const isSearch = algorithmSelect.value === 'linear_search' || algorithmSelect.value === 'binary_search';
        searchTargetGroup.classList.toggle('hidden', !isSearch);
        const parsed = parseDataset(datasetInput.value);
        if (parsed.valid) renderBars(parsed.data);
    });

    btnRandomDataset.addEventListener('click', () => {
        clearError();
        stopTimer();
        isRunning = false;
        isPaused = false;
        updatePlaybackButtons();

        const randomArr = Array.from({ length: 10 }, () => Math.floor(Math.random() * 95) + 5);
        if (algorithmSelect.value === 'binary_search') {
            randomArr.sort((a, b) => a - b);
        }
        datasetInput.value = randomArr.join(', ');
        renderBars(randomArr);
        stepCommentary.textContent = 'Generated new random dataset.';
    });

    btnSortDataset.addEventListener('click', () => {
        clearError();
        const parsed = parseDataset(datasetInput.value);
        if (!parsed.valid) {
            showError(parsed.error);
            return;
        }
        const sorted = [...parsed.data].sort((a, b) => a - b);
        datasetInput.value = sorted.join(', ');
        renderBars(sorted);
        stepCommentary.textContent = 'Dataset sorted in ascending order.';
    });

    btnStart.addEventListener('click', prepareAndStart);

    btnPause.addEventListener('click', () => {
        if (!isRunning || isPaused) return;
        stopTimer();
        isPaused = true;
        updatePlaybackButtons();
        stepCommentary.textContent += ' (Paused)';
    });

    btnResume.addEventListener('click', () => {
        if (!isPaused) return;
        playSteps();
    });

    btnRestart.addEventListener('click', () => {
        if (animationSteps.length === 0) {
            prepareAndStart();
            return;
        }
        currentStepIndex = 0;
        playSteps();
    });

    speedRange.addEventListener('input', () => {
        animationDelay = parseInt(speedRange.value, 10);
        const speedFactor = (500 / animationDelay).toFixed(1);
        speedLabel.textContent = `${speedFactor}x (${animationDelay}ms)`;
        if (isRunning && !isPaused) {
            playSteps();
        }
    });

    async function loadSavedExperiments() {
        try {
            const response = await fetch('algolab_api.php?action=list');
            const payload = await response.json();
            if (!payload.success) {
                savedExperimentsList.innerHTML = `<li class="muted">${payload.message}</li>`;
                return;
            }
            const items = payload.data.experiments || [];
            if (items.length === 0) {
                savedExperimentsList.innerHTML = '<li class="muted">No saved AlgoLab experiments yet.</li>';
                return;
            }

            savedExperimentsList.innerHTML = '';
            items.forEach(exp => {
                const li = document.createElement('li');
                const titleSpan = document.createElement('span');
                titleSpan.textContent = `${exp.title} (${exp.experiment_data.algorithm})`;

                const actionsDiv = document.createElement('div');
                actionsDiv.className = 'saved-item-actions';

                const loadBtn = document.createElement('button');
                loadBtn.className = 'btn btn-outline';
                loadBtn.textContent = 'Load';
                loadBtn.onclick = () => {
                    const data = exp.experiment_data;
                    algorithmSelect.value = data.algorithm;
                    algorithmSelect.dispatchEvent(new Event('change'));
                    datasetInput.value = data.dataset.join(', ');
                    if (data.target_value !== null && data.target_value !== undefined) {
                        targetInput.value = data.target_value;
                    }
                    experimentTitle.value = exp.title;
                    renderBars(data.dataset);
                    stepCommentary.textContent = `Loaded experiment "${exp.title}".`;
                };

                const delBtn = document.createElement('button');
                delBtn.className = 'btn btn-danger';
                delBtn.textContent = 'Delete';
                delBtn.onclick = async () => {
                    await fetch('algolab_api.php', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({ action: 'delete', experiment_id: exp.experiment_id })
                    });
                    loadSavedExperiments();
                };

                actionsDiv.appendChild(loadBtn);
                actionsDiv.appendChild(delBtn);
                li.appendChild(titleSpan);
                li.appendChild(actionsDiv);
                savedExperimentsList.appendChild(li);
            });
        } catch (err) {
            savedExperimentsList.innerHTML = '<li class="muted">Offline / Local preview mode (API unavailable).</li>';
        }
    }

    btnSaveExperiment.addEventListener('click', async () => {
        clearError();
        const parsed = parseDataset(datasetInput.value);
        if (!parsed.valid) {
            showError(parsed.error);
            return;
        }

        const title = experimentTitle.value.trim() || `${algorithmSelect.options[algorithmSelect.selectedIndex].text} Run`;
        const algorithm = algorithmSelect.value;
        const isSearch = algorithm === 'linear_search' || algorithm === 'binary_search';
        const targetVal = isSearch && targetInput.value.trim() !== '' ? Number(targetInput.value) : null;

        const requestBody = {
            action: 'save',
            user_id: window.COREX_USER_ID,
            lab_type: 'algorithm',
            title: title,
            experiment_data: {
                algorithm: algorithm,
                dataset: parsed.data,
                target_value: targetVal,
                speed_ms: animationDelay,
                last_metrics: lastExecutionResult ? {
                    comparisons: lastExecutionResult.comparisons,
                    swaps: lastExecutionResult.swaps,
                    accesses: lastExecutionResult.accesses
                } : null
            }
        };

        try {
            saveStatus.textContent = 'Saving...';
            const response = await fetch('algolab_api.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(requestBody)
            });
            const result = await response.json();
            saveStatus.textContent = result.message;
            if (result.success) {
                loadSavedExperiments();
            }
        } catch (err) {
            saveStatus.textContent = 'Could not reach algolab_api.php. Ensure Apache & MySQL are running.';
        }
    });

    btnVerifyChallenge.addEventListener('click', () => {
        if (!lastExecutionResult) {
            showError('Run an algorithm first before generating a challenge result payload.');
            return;
        }
        const challengeId = parseInt(challengeIdInput.value, 10) || 1;
        const challengeContract = {
            user_id: window.COREX_USER_ID,
            challenge_id: challengeId,
            lab_type: 'algorithm',
            submission_data: lastExecutionResult
        };
        challengePayloadPreview.textContent = JSON.stringify(challengeContract, null, 2);
    });

    const initialParsed = parseDataset(datasetInput.value);
    if (initialParsed.valid) {
        renderBars(initialParsed.data);
    }
    loadSavedExperiments();
});