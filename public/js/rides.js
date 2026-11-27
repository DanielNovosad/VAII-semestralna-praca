class RideSearch {
    constructor() {
        this.form = document.getElementById('filterForm');
        this.list = document.getElementById('zoznamJazd');
        this.count = document.getElementById('pocetVysledkov');
        this.noResults = document.getElementById('ziadneVysledky');
        this.error = document.getElementById('chybaFiltra');
        this.sortSelect = document.getElementById('triedenie');

        this.rides = [];

        this.form.addEventListener('submit', (event) => {
            event.preventDefault();
            this.search();
        });

        this.form.addEventListener('reset', () => {
            setTimeout(() => this.search(), 0);
        });

        this.sortSelect.addEventListener('change', () => {
            this.sortRides();
            this.showRides();
        });

        this.search();
    }

    search() {
        const departure = document.getElementById('odkial').value;
        const destination = document.getElementById('kam').value;
        const date = document.getElementById('datum').value;
        const minPrice = document.getElementById('minCena').value;
        const maxPrice = document.getElementById('maxCena').value;

        if (minPrice !== '' && Number(minPrice) < 0) {
            this.showError('Minimálna cena nemôže byť záporná.');
            return;
        }

        if (maxPrice !== '' && Number(maxPrice) < 0) {
            this.showError('Maximálna cena nemôže byť záporná.');
            return;
        }

        if (minPrice !== '' && maxPrice !== '' && Number(minPrice) > Number(maxPrice)) {
            this.showError('Minimálna cena nemôže byť vyššia ako maximálna.');
            return;
        }

        const parameters = new URLSearchParams();

        parameters.append('departure', departure);
        parameters.append('destination', destination);
        parameters.append('date', date);
        parameters.append('minPrice', minPrice);
        parameters.append('maxPrice', maxPrice);

        const url = this.form.dataset.filterUrl + '&' + parameters.toString();

        this.error.style.display = 'none';

        fetch(url, {
            method: 'GET',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        })
            .then(response => {
                if (!response.ok) {
                    throw new Error('Nepodarilo sa načítať jazdy.');
                }

                return response.json();
            })
            .then(data => {
                if (data.error) {
                    this.showError(data.error);
                    return;
                }

                this.rides = data.rides;
                this.sortRides();
                this.showRides();
            })
            .catch(error => {
                this.showError(error.message);
            });
    }

    sortRides() {
        const sort = this.sortSelect.value;

        if (sort === 'priceAsc') {
            this.rides.sort((a, b) => a.price - b.price);
        } else if (sort === 'priceDesc') {
            this.rides.sort((a, b) => b.price - a.price);
        } else if (sort === 'dateAsc') {
            this.rides.sort((a, b) => a.timestamp - b.timestamp);
        } else if (sort === 'dateDesc') {
            this.rides.sort((a, b) => b.timestamp - a.timestamp);
        }
    }

    showRides() {
        this.list.innerHTML = '';

        this.count.textContent = this.rides.length;

        if (this.rides.length === 0) {
            this.noResults.style.display = 'block';
        } else {
            this.noResults.style.display = 'none';
        }

        for (const ride of this.rides) {
            const card = document.createElement('article');
            card.className = 'karta-jazdy';

            const info = document.createElement('div');

            const title = document.createElement('h2');
            title.textContent = ride.departure + ' → ' + ride.destination;

            const date = document.createElement('p');
            date.textContent = new Date(ride.timestamp * 1000).toLocaleString('sk-SK');

            const actions = document.createElement('div');
            actions.className = 'akcie-jazdy';

            const edit = document.createElement('a');
            edit.href = ride.editUrl;
            edit.className = 'tlacidlo-upravit';
            edit.textContent = 'Upraviť';

            const deleteForm = document.createElement('form');
            deleteForm.method = 'post';
            deleteForm.action = ride.deleteUrl;

            const id = document.createElement('input');
            id.type = 'hidden';
            id.name = 'id';
            id.value = ride.id;

            const deleteButton = document.createElement('button');
            deleteButton.type = 'submit';
            deleteButton.className = 'tlacidlo-vymazat';
            deleteButton.textContent = 'Vymazať';

            deleteForm.addEventListener('submit', (event) => {
                if (!confirm('Naozaj chcete vymazať túto jazdu?')) {
                    event.preventDefault();
                }
            });

            deleteForm.appendChild(id);
            deleteForm.appendChild(deleteButton);

            actions.appendChild(edit);
            actions.appendChild(deleteForm);

            info.appendChild(title);
            info.appendChild(date);
            info.appendChild(actions);

            const priceBox = document.createElement('div');
            priceBox.className = 'cena';

            const price = document.createElement('strong');
            price.textContent = ride.price.toFixed(2).replace('.', ',') + ' € / osoba';

            const seats = document.createElement('span');
            seats.textContent = ride.availableSeats + ' voľné miesta';

            priceBox.appendChild(price);
            priceBox.appendChild(seats);

            card.appendChild(info);
            card.appendChild(priceBox);

            this.list.appendChild(card);
        }
    }

    showError(message) {
        this.error.textContent = message;
        this.error.style.display = 'block';
    }
}

document.addEventListener('DOMContentLoaded', () => {
    new RideSearch();
});
