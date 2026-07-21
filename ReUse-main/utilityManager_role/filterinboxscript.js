// Wait for the DOM (HTML) to fully load before running the script
document.addEventListener('DOMContentLoaded', function() {

    // 1. NOW we select the elements
    const filterBtn = document.getElementById('filterBtn');
    const filterMenu = document.getElementById('filterMenu');
    const filterOptions = document.querySelectorAll('.filter-dropdown a');
    const messageCards = document.querySelectorAll('.message-card');

    console.log("DOM fully loaded. Found " + messageCards.length + " cards."); // This should now show 4!

    // 2. Toggle Menu Logic
    if(filterBtn) {
        filterBtn.addEventListener('click', function() {
            filterMenu.classList.toggle('hidden');
        });
    }

    // 3. Filtering Logic
    filterOptions.forEach(option => {
        option.addEventListener('click', function(e) {
            e.preventDefault();
            
            const selectedFilter = this.getAttribute('data-filter');
            console.log("User clicked filter: " + selectedFilter);

            messageCards.forEach(card => {
                const cardCategory = card.getAttribute('data-category');
                
                // If filter is 'all' OR matches the card category, show it.
                if (selectedFilter === 'all' || selectedFilter === cardCategory) {
                    card.style.display = 'flex';
                } else {
                    card.style.display = 'none';
                }
            });

            // Hide menu after selection
            if(filterMenu) filterMenu.classList.add('hidden');
        });
    });

    // Optional: Close menu when clicking outside
    window.addEventListener('click', function(e) {
        if (filterBtn && filterMenu && !filterBtn.contains(e.target) && !filterMenu.contains(e.target)) {
            filterMenu.classList.add('hidden');
        }
    });

    /* --- NEW SEARCH LOGIC --- */
    
    // 1. Select the search input field
    // We look for the <input> inside the .search-box class
    const searchInput = document.querySelector('.search-box input');

    // 2. Listen for typing (the 'input' event triggers on every keystroke)
    if (searchInput) {
        searchInput.addEventListener('input', function(e) {
            
            // Get what the user typed and make it lowercase (so 'Badge' matches 'badge')
            const searchTerm = e.target.value.toLowerCase();

            // Loop through all cards
            messageCards.forEach(card => {
                // Get all text inside the card (Title, Date, Tag)
                const cardContent = card.innerText.toLowerCase();

                // Check if the search term exists inside the card's text
                if (cardContent.includes(searchTerm)) {
                    card.style.display = 'flex'; // Show match
                } else {
                    card.style.display = 'none'; // Hide non-match
                }
            });
        });
    }

});