
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>CipherLab | CoreX</title>

    <link rel="stylesheet" href="cipherlab.css">
</head>

<body>

    <div class="page-shell">

        <!-- HEADER -->
        <header class="site-header">

            <a href="#" class="brand">
                <span class="brand-mark">C</span>
                <span>COREX <span class="brand-divider">/</span> CIPHERLAB</span>
            </a>

            <div class="system-status">
                <span class="status-dot"></span>
                ENCRYPTION LAB ONLINE
            </div>

        </header>


        <!-- INTRODUCTION -->
        <section class="hero">

            <p class="eyebrow">INTERACTIVE TECHNOLOGY WORKSHOP</p>

            <h1>
                Welcome to <span>CipherLab</span>
            </h1>

            <p class="hero-copy">
                Explore encryption, experiment with ciphers
                and discover how information is transformed.
            </p>

        </section>


        <!-- NAVIGATION TABS -->
        <nav class="tabs">

            <button class="tab-button active" data-tab="caesar">
                <span class="tab-number">01</span>
                Caesar Cipher
            </button>

            <button class="tab-button" data-tab="substitution">
                <span class="tab-number">02</span>
                Substitution
            </button>

            <button class="tab-button" data-tab="binary">
                <span class="tab-number">03</span>
                Binary Converter
            </button>

        </nav>


        <!-- ================================= -->
        <!-- TAB 1: CAESAR CIPHER -->
        <!-- ================================= -->

        <section class="tool-panel" id="caesar">

            <div class="section-heading">

                <div>
                    <p class="eyebrow">CLASSICAL ENCRYPTION / 01</p>

                    <h2>Caesar Cipher</h2>

                    <p>
                        Shift each letter forward or backward
                        through the alphabet.
                    </p>
                </div>

                <div class="section-icon">↔</div>

            </div>


            <!-- CAESAR MAIN LAYOUT -->
            <div class="caesar-layout">


                <!-- INPUT AND CONTROLS -->
                <div class="form-card">

                    <label for="caesarMessage">
                        Your message
                    </label>

                    <textarea
                        id="caesarMessage"
                        placeholder="Enter a message to encrypt or decrypt..."
                    ></textarea>


                    <!-- SHIFT CONTROL -->
                    <div class="shift-heading">

                        <label for="shift">
                            Shift value
                        </label>

                        <span id="shiftDisplay">3</span>

                    </div>

                    <input
                        type="range"
                        id="shift"
                        min="0"
                        max="25"
                        value="3"
                    >

                    <div class="range-labels">
                        <span>0</span>
                        <span>25</span>
                    </div>


                    <!-- ENCRYPTION BUTTONS -->
                    <div class="button-row">

                        <button
                            type="button"
                            class="primary-button"
                            id="encryptBtn"
                        >
                            Encrypt message
                        </button>

                        <button
                            type="button"
                            class="secondary-button"
                            id="decryptBtn"
                        >
                            Decrypt message
                        </button>

                    </div>


                    <!-- EXTRA BUTTONS -->
                    <div class="button-row">

                        <button
                            type="button"
                            class="secondary-button"
                            id="copyCaesar"
                        >
                            Copy result
                        </button>

                        <button
                            type="button"
                            class="secondary-button"
                            id="clearCaesar"
                        >
                            Clear
                        </button>

                    </div>

                </div>


                <!-- OUTPUT -->
                <div class="result-card">

                    <div class="card-heading">

                        <h3>Result</h3>

                        <span class="mini-label">OUTPUT</span>

                    </div>

                    <textarea
                        id="caesarResult"
                        placeholder="Your result will appear here..."
                        readonly
                    ></textarea>

                </div>


                <!-- CAESAR CIPHER WHEEL -->
                <div class="wheel-card">

                    <div class="wheel-heading">

                        <div>
                            <p class="eyebrow">VISUAL ENCRYPTION</p>

                            <h3>Caesar Cipher Wheel</h3>

                            <p>
                                Drag the inner ring or change the shift
                                slider to rotate the alphabet.
                            </p>
                        </div>

                        <span class="wheel-status">
                            LIVE WHEEL
                        </span>

                    </div>


                    <!-- INTERACTIVE WHEEL -->
                    <div class="wheel-area">

                        <div class="cipher-wheel" id="cipherWheel">

                            <div
                                class="wheel-ring outer-ring"
                                id="outerRing"
                            ></div>

                            <div
                                class="wheel-ring inner-ring"
                                id="innerRing"
                            ></div>

                            <div class="wheel-center">

                                <span class="center-small">
                                    COREX
                                </span>

                                <strong>CAESAR</strong>

                                <span class="center-small">
                                    SHIFT <span id="wheelShift">3</span>
                                </span>

                            </div>

                        </div>

                    </div>


                    <p class="wheel-caption">
                        OUTER RING: ORIGINAL ALPHABET
                        <span>•</span>
                        INNER RING: SHIFTED ALPHABET
                    </p>

                </div>

            </div>

        </section>



        <!-- ================================= -->
        <!-- TAB 2: SUBSTITUTION CIPHER -->
        <!-- ================================= -->

        <section class="tool-panel" id="substitution" hidden>

            <div class="section-heading">

                <div>
                    <p class="eyebrow">CLASSICAL ENCRYPTION / 02</p>

                    <h2>Substitution Cipher</h2>

                    <p>
                        Replace each alphabet letter using a
                        26-letter substitution key.
                    </p>
                </div>

                <div class="section-icon">⌘</div>

            </div>


            <div class="tool-grid">


                <!-- INPUT -->
                <div class="form-card">

                    <label for="subMessage">
                        Your message
                    </label>

                    <textarea
                        id="subMessage"
                        placeholder="Type a message to encrypt or decrypt..."
                    ></textarea>


                    <label for="subKey">
                        Substitution alphabet
                    </label>

                    <input
                        type="text"
                        id="subKey"
                        placeholder="Example: QWERTYUIOPASDFGHJKLZXCVBNM"
                        maxlength="26"
                    >

                    <p class="helper-text">
                        Enter all 26 letters A–Z exactly once.
                        The key is matched by letter position.
                    </p>


                    <!-- BUTTONS -->
                    <div class="button-row">

                        <button
                            type="button"
                            class="primary-button"
                            id="subEncryptBtn"
                        >
                            Encrypt message
                        </button>

                        <button
                            type="button"
                            class="secondary-button"
                            id="subDecryptBtn"
                        >
                            Decrypt message
                        </button>

                    </div>


                    <button
                        type="button"
                        class="secondary-button full-button"
                        id="clearSub"
                    >
                        Clear
                    </button>

                </div>


                <!-- OUTPUT -->
                <div class="result-card">

                    <div class="card-heading">

                        <h3>Result</h3>

                        <span class="mini-label">OUTPUT</span>

                    </div>

                    <textarea
                        id="subResult"
                        placeholder="Your result will appear here..."
                        readonly
                    ></textarea>

                </div>

            </div>

        </section>



        <!-- ================================= -->
        <!-- TAB 3: BINARY CONVERTER -->
        <!-- ================================= -->

        <section class="tool-panel" id="binary" hidden>

            <div class="section-heading">

                <div>
                    <p class="eyebrow">NUMBER REPRESENTATION / 03</p>

                    <h2>Binary Converter</h2>

                    <p>
                        Convert supported text characters into
                        8-bit binary and convert binary back to text.
                    </p>
                </div>

                <div class="section-icon">01</div>

            </div>


            <div class="tool-grid">


                <!-- INPUT -->
                <div class="form-card">

                    <label for="binaryInput">
                        Text or binary input
                    </label>

                    <textarea
                        id="binaryInput"
                        placeholder="Enter text, or binary groups such as 01001000 01101001..."
                    ></textarea>


                    <!-- CONVERSION BUTTONS -->
                    <div class="button-row">

                        <button
                            type="button"
                            class="primary-button"
                            id="textToBinaryBtn"
                        >
                            Text to binary
                        </button>

                        <button
                            type="button"
                            class="secondary-button"
                            id="binaryToTextBtn"
                        >
                            Binary to text
                        </button>

                    </div>


                    <button
                        type="button"
                        class="secondary-button full-button"
                        id="clearBinary"
                    >
                        Clear
                    </button>


                    <p class="helper-text">
                        Supports ASCII characters.
                        Binary input must contain valid 8-bit groups.
                    </p>

                </div>


                <!-- OUTPUT -->
                <div class="result-card">

                    <div class="card-heading">

                        <h3>Result</h3>

                        <span class="mini-label">OUTPUT</span>

                    </div>

                    <textarea
                        id="binaryResult"
                        placeholder="Your converted result will appear here..."
                        readonly
                    ></textarea>

                </div>

            </div>

        </section>


    <!-- MY SAVED EXPERIMENTS -->
    <section class="experiments-section">

        <div class="section-heading">
            <div>
                <p class="eyebrow">PERSONAL WORKSPACE</p>
                <h2>My Experiments</h2>
                <p>Save your cipher work and revisit it later.</p>
            </div>
        </div>

        <div class="form-card">

            <label for="experimentTitle">
                Experiment title
            </label>

            <input
                type="text"
                id="experimentTitle"
                placeholder="e.g. My Caesar Cipher Experiment"
                maxlength="100"
            >

            <div class="button-row">

                <button
                    type="button"
                    class="primary-button"
                    id="saveExperimentBtn"
                >
                    Save Experiment
                </button>

                <button
                    type="button"
                    class="secondary-button"
                    id="loadExperimentsBtn"
                >
                    Load Experiments
                </button>

            </div>

            <p id="experimentStatus" class="helper-text"></p>

        </div>

        <div id="savedExperiments"></div>

    </section>


        <!-- FOOTER -->
        <footer class="site-footer">

            <span>COREX / CIPHERLAB</span>

            <span>EXPLORE. EXPERIMENT. ENGINEER.</span>

        </footer>

    </div>


    <!-- JAVASCRIPT -->
    <script src="cipherlab.js"></script>

</body>

</html>
