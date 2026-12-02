document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.querySelector('#live-search-input');
    const dropdown = document.querySelector('#search-dropdown');

    if (!searchInput || !dropdown) return;

    searchInput.addEventListener('input', function () {
        const query = this.value.trim();

        if (query.length < 2) {
            dropdown.style.display = 'none';
            return;
        }

        fetch(`/search-live?query=${encodeURIComponent(query)}`)
            .then(response => response.json())
            .then(games => {
                dropdown.innerHTML = '';

                if (games.length === 0) {
                    dropdown.innerHTML = '<div style="padding: 15px; color: #ccc;">Ничего не найдено</div>';
                } else {
                    games.forEach(game => {
                        dropdown.innerHTML += `
                            <a href="/game/${game.UniqueID}" style="display: block; padding: 15px; color: white; text-decoration: none; border-bottom: 1px solid #2D4B72;">
                                ${game.title}
                            </a>
                        `;
                    });
                }

                dropdown.style.display = 'block';
            });
    });

    document.addEventListener('click', function (e) {
        if (!e.target.closest('.search-container')) {
            dropdown.style.display = 'none';
        }
    });
});