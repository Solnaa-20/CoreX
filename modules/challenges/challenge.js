
// Get the search and filter elements
const searchInput = document.getElementById("searchInput");
const labFilter = document.getElementById("labFilter");
const difficultyFilter = document.getElementById("difficultyFilter");

// Get all challenge cards
const challengeCards = document.querySelectorAll(".challenge-card");

// Function to filter challenges
function filterChallenges() {

    const searchValue = searchInput.value.toLowerCase();
    const selectedLab = labFilter.value;
    const selectedDifficulty = difficultyFilter.value;

    challengeCards.forEach(function(card) {

        const title = card.querySelector("h2").textContent.toLowerCase();
        const description = card.querySelector("p").textContent.toLowerCase();

        const lab = card.dataset.lab;
        const difficulty = card.dataset.difficulty;

        // Check whether each challenge matches the filters
        const matchesSearch =
            title.includes(searchValue) ||
            description.includes(searchValue);

        const matchesLab =
            selectedLab === "all" || lab === selectedLab;

        const matchesDifficulty =
            selectedDifficulty === "all" ||
            difficulty === selectedDifficulty;

        // Show or hide the challenge card
        if (matchesSearch && matchesLab && matchesDifficulty) {
            card.style.display = "block";
        } else {
            card.style.display = "none";
        }

    });
}

// Listen for changes in the search and filters
searchInput.addEventListener("input", filterChallenges);
labFilter.addEventListener("change", filterChallenges);
difficultyFilter.addEventListener("change", filterChallenges);
