
function updateMenuRatingDisplay(updatedMenus) {
    updatedMenus.forEach(function (menuData) {
        const menuId = menuData.menu_id;

        // Update rating di featured section
        const featuredElement = document.querySelector(`.featured-menus[data-menu-id="${menuId}"]`);
        if (featuredElement) {
            const starsContainer = featuredElement.querySelector('.stars-display');
            const ratingText = featuredElement.querySelector('.rating-text');

            if (starsContainer) {
                starsContainer.innerHTML = menuData.rating_stars;
            }

            if (ratingText) {
                ratingText.innerHTML = `${menuData.average_rating} bintang (${menuData.total_reviews} ulasan)`;
            }
        }

        // Update rating di menu section
        const menuElement = document.querySelector(`.menus[data-menu-id="${menuId}"]`);
        if (menuElement) {
            const starsContainer = menuElement.querySelector('.stars-display');
            const ratingText = menuElement.querySelector('.rating-text');

            if (starsContainer) {
                starsContainer.innerHTML = menuData.rating_stars;
            }

            if (ratingText) {
                if (menuData.total_reviews > 0) {
                    ratingText.innerHTML = `<strong>${menuData.average_rating}</strong> <small class="text-muted">(${menuData.total_reviews} ulasan)</small>`;
                } else {
                    ratingText.innerHTML = `<small class="text-muted">Belum ada ulasan</small>`;
                }
            }
        }
    });
}

// Function untuk submit rating dengan AJAX
function submitRating(formData) {
    fetch('/rating', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify(formData)
    })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Update tampilan rating secara realtime
                if (data.data && data.data.updated_menus) {
                    updateMenuRatingDisplay(data.data.updated_menus);
                }

                // Tampilkan pesan sukses
                alert(data.message);

                // Reset form jika diperlukan
                // document.getElementById('rating-form').reset();
            } else {
                alert('Error: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Terjadi kesalahan saat menyimpan rating.');
        });
}

// Function untuk refresh rating data semua menu
function refreshAllRatings() {
    // Ambil semua menu ID yang ada di halaman
    const menuElements = document.querySelectorAll('[data-menu-id]');
    const menuIds = Array.from(menuElements).map(el => el.getAttribute('data-menu-id'));

    if (menuIds.length > 0) {
        fetch('/rating/get-updated', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({ menu_ids: menuIds })
        })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    updateMenuRatingDisplay(data.updated_menus);
                }
            })
            .catch(error => {
                console.error('Error refreshing ratings:', error);
            });
    }
}

// Auto refresh setiap 30 detik (opsional)
setInterval(refreshAllRatings, 30000);

// Contoh penggunaan untuk form rating
document.addEventListener('DOMContentLoaded', function () {
    const ratingForm = document.getElementById('rating-form');
    if (ratingForm) {
        ratingForm.addEventListener('submit', function (e) {
            e.preventDefault();

            const formData = new FormData(this);
            const jsonData = {};
            formData.forEach((value, key) => {
                jsonData[key] = value;
            });

            submitRating(jsonData);
        });
    }
});