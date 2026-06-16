// ===============================
// IMAGE PREVIEW
// ===============================

function previewImage(event) {
    const image = document.getElementById("preview");
    image.src = URL.createObjectURL(event.target.files[0]);
    image.style.display = "block";
}

// ===============================
// BOOKING PRICE CALCULATOR
// ===============================

function calculateTotal() {
    let startDate   = document.getElementById("start_date").value;
    let endDate     = document.getElementById("end_date").value;
    let pricePerDay = document.getElementById("price_per_day").value;

    if (startDate && endDate) {
        let start      = new Date(startDate);
        let end        = new Date(endDate);
        let difference = (end - start) / (1000 * 60 * 60 * 24);

        if (difference > 0) {
            let total = difference * pricePerDay;
            document.getElementById("total_price").innerHTML = "Total Price: Rs " + total;
        }
    }
}

// ===============================
// DELETE CONFIRMATION
// ===============================

function confirmDelete() {
    return confirm("Are you sure you want to delete this item?");
}

// ===============================
// SUCCESS MESSAGE
// ===============================

function showSuccess(message) {
    alert(message);
}

// ===============================
// ALL INTERACTIVE LOGIC AFTER DOM READY
// ===============================

document.addEventListener('DOMContentLoaded', function () {

    // Detect base path
    let base = '';
    if (window.location.pathname.indexOf('/bhadaa-maa') !== -1) {
        base = '/bhadaa-maa';
    }

    const isIndexPage   = !!document.getElementById('latest');        // index.php has #latest section
    const hasCatBtns    = document.querySelectorAll('.cat-btn').length > 0;
    const hasProductCards = document.querySelectorAll('.product-card').length > 0;

    // -----------------------------------------------------------------------
    // NAVBAR DROPDOWN — always navigate to browse_items.php
    // -----------------------------------------------------------------------
    document.querySelectorAll('.dropdown-content a').forEach(function (link) {
        link.addEventListener('click', function (e) {
            e.stopPropagation();
            // Always navigate — never intercept for on-page filtering
            window.location.href = this.getAttribute('href');
        });
    });

    // -----------------------------------------------------------------------
    // NAVBAR LIVE SEARCH
    // -----------------------------------------------------------------------
    (function () {
        const input = document.getElementById('search');
        if (!input) return;

        let resultsBox = document.getElementById('search-results');
        if (!resultsBox) {
            resultsBox = document.createElement('div');
            resultsBox.id = 'search-results';
            resultsBox.className = 'search-results';
            input.parentNode.appendChild(resultsBox);
        }

        let timeout = null;

        input.addEventListener('input', function () {
            const q = this.value.trim();

            // On index.php — filter visible product cards client-side
            if (hasProductCards) {
                const filter = q.toUpperCase();
                document.querySelectorAll('.product-card').forEach(function (card) {
                    const title = card.querySelector('h3');
                    if (!title) return;
                    card.style.display = title.innerText.toUpperCase().includes(filter) ? '' : 'none';
                });
                resultsBox.style.display = 'none';
                return;
            }

            // On other pages — fetch from search.php
            clearTimeout(timeout);
            if (q.length < 2) {
                resultsBox.innerHTML = '';
                resultsBox.style.display = 'none';
                return;
            }

            timeout = setTimeout(function () {
                fetch(base + '/search.php?q=' + encodeURIComponent(q))
                    .then(function (r) { return r.json(); })
                    .then(function (data) {
                        resultsBox.innerHTML = '';
                        if (!data || data.length === 0) {
                            resultsBox.style.display = 'none';
                            return;
                        }
                        data.forEach(function (item) {
                            const a = document.createElement('a');
                            a.href = base + '/item_details.php?id=' + item.id;
                            a.innerText = item.title + ' — Rs ' + item.price;
                            resultsBox.appendChild(a);
                        });
                        resultsBox.style.display = 'block';
                    })
                    .catch(function () {
                        resultsBox.style.display = 'none';
                    });
            }, 250);
        });

        // Hide results on outside click
        document.addEventListener('click', function (e) {
            if (!resultsBox.contains(e.target) && e.target.id !== 'search') {
                resultsBox.style.display = 'none';
            }
        });

        // Enter key goes to first result
        input.addEventListener('keydown', function (e) {
            if (e.key === 'Enter') {
                // If on index.php, go to browse_items with search query
                if (hasProductCards) {
                    const q = this.value.trim();
                    if (q) {
                        window.location.href = base + '/browse_items.php?search=' + encodeURIComponent(q);
                    }
                    return;
                }
                const first = resultsBox.querySelector('a');
                if (first && resultsBox.style.display === 'block') {
                    e.preventDefault();
                    window.location.href = first.href;
                }
            }
        });
    })();

    // -----------------------------------------------------------------------
    // CATEGORY FILTER BUTTONS (on index.php homepage only)
    // -----------------------------------------------------------------------
    (function () {
        const catButtons  = document.querySelectorAll('.cat-btn');
        const productCards = document.querySelectorAll('.product-card');
        if (catButtons.length === 0 || productCards.length === 0) return;

        function setActive(btn) {
            catButtons.forEach(function (b) { b.classList.remove('active'); });
            if (btn) btn.classList.add('active');
        }

        function filterByCategory(cat) {
            productCards.forEach(function (card) {
                const c = card.getAttribute('data-category') || 'Other';
                card.style.display = (cat === 'all' || c.toLowerCase() === cat.toLowerCase()) ? '' : 'none';
            });
        }

        catButtons.forEach(function (btn) {
            btn.addEventListener('click', function () {
                setActive(this);
                filterByCategory(this.getAttribute('data-cat'));
            });
        });

        // Set "All" active by default
        const allBtn = Array.from(catButtons).find(function (b) { return b.getAttribute('data-cat') === 'all'; });
        if (allBtn) setActive(allBtn);
    })();

});