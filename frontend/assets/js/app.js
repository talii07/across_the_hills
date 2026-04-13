// Across The Hills - Frontend Application Logic

const API_BASE_URL = 'http://localhost:8000/api'; // Adjust based on your local server

async function fetchData(endpoint) {
    try {
        const response = await fetch(`${API_BASE_URL}/${endpoint}`);
        if (!response.ok) throw new Error('API Error');
        return await response.json();
    } catch (error) {
        console.warn(`Falling back to mock data for ${endpoint}`);
        const mockResponse = await fetch('assets/data/mock.json');
        const mockData = await mockResponse.json();
        if (endpoint.startsWith('destinations')) {
            if (endpoint.includes('/')) {
                const slug = endpoint.split('/').pop();
                return mockData.destinations.find(d => d.slug === slug);
            }
            return { destinations: mockData.destinations };
        }
        if (endpoint === 'tour-guides') return { guides: mockData.guides };
        return mockData;
    }
}

document.addEventListener('DOMContentLoaded', () => {
    // Initialize mobile menu wrapper
    navSlide();

    // Determine which page we are on
    const path = window.location.pathname;
    const page = path.split('/').pop();

    if (page === 'index.html' || page === '') {
        loadFeaturedDestinations();
    } else if (page === 'destinations.html') {
        loadAllDestinations();
    } else if (page === 'guides.html') {
        loadGuides();
    } else if (page === 'details.html') {
        loadDestinationDetails();
    } else if (page === 'contact.html') {
        setupBookingForm();
        loadBookingDropdowns();
    }
});

const navSlide = () => {
    const burger = document.querySelector('.menu-toggle');
    const nav = document.querySelector('.nav-links');
    
    if (burger && nav) {
        burger.addEventListener('click', () => {
            // Toggle Nav
            nav.classList.toggle('nav-active');
            
            // Burger Animation
            burger.classList.toggle('toggle');
        });
    }
}

async function loadFeaturedDestinations() {
    const container = document.getElementById('destinations-container');
    if (!container) return;

    try {
        const data = await fetchData('destinations?limit=3');
        renderDestinations(data.destinations, container);
    } catch (error) {
        console.error('Error loading featured destinations:', error);
        container.innerHTML = '<p>Check back soon for featured places!</p>';
    }
}

let allDestinations = [];

async function loadAllDestinations() {
    const container = document.getElementById('destinations-list');
    const searchInput = document.getElementById('destination-search');
    if (!container) return;

    try {
        const data = await fetchData('destinations');
        allDestinations = data.destinations;
        renderDestinations(allDestinations, container);
        
        if (searchInput) {
            searchInput.addEventListener('input', (e) => {
                const query = e.target.value.toLowerCase();
                const filtered = allDestinations.filter(d => 
                    d.name.toLowerCase().includes(query) || 
                    d.description.toLowerCase().includes(query)
                );
                renderDestinations(filtered, container);
            });
        }
    } catch (error) {
        console.error('Error loading destinations:', error);
        container.innerHTML = '<p>Unable to load destinations at this time.</p>';
    }
}

function renderDestinations(destinations, container) {
    if (!destinations || destinations.length === 0) {
        container.innerHTML = '<p>No destinations found.</p>';
        return;
    }

    container.innerHTML = destinations.map(dest => `
        <div class="dest-card" onclick="window.location.href='details.html?slug=${dest.slug}'">
            <img src="${dest.image_url}" alt="${dest.name}">
            <div class="dest-overlay">
                <h3>${dest.name}</h3>
                <p>${dest.description}</p>
            </div>
        </div>
    `).join('');
}

async function loadGuides() {
    const container = document.getElementById('guides-list');
    if (!container) return;

    try {
        const data = await fetchData('tour-guides');
        
        container.innerHTML = data.guides.map(guide => `
            <div class="card">
                <div class="guide-header">
                    <img src="${guide.image_url}" style="width: 100px; height: 100px; border-radius: 50%; object-fit: cover; flex-shrink: 0;">
                    <div class="guide-info">
                        <h3>${guide.name}</h3>
                        <p style="color: var(--accent);">${guide.experience_years} Years Experience</p>
                    </div>
                </div>
                <p style="margin-top: 1.5rem; color: var(--text-muted); word-wrap: break-word; overflow-wrap: break-word;">${guide.bio}</p>
                <div style="margin-top: 1rem; font-size: 0.9rem;">
                    Rating: ${'★'.repeat(guide.rating)}${'☆'.repeat(5 - guide.rating)}
                </div>
            </div>
        `).join('');
    } catch (error) {
        console.error('Error loading guides:', error);
        container.innerHTML = '<p>Meet our guides later!</p>';
    }
}

async function loadDestinationDetails() {
    const slug = new URLSearchParams(window.location.search).get('slug');
    if (!slug) return;

    try {
        const dest = await fetchData(`destinations/${slug}`);

        document.getElementById('dest-name').innerText = dest.name;
        document.getElementById('dest-location').innerText = dest.location;
        document.getElementById('dest-long-description').innerText = dest.long_description;
        document.getElementById('details-hero').style.backgroundImage = `linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('${dest.image_url}')`;
        document.getElementById('book-this').href = `contact.html?dest=${dest.id}`;
    } catch (error) {
        console.error('Error loading destination details:', error);
    }
}

async function loadBookingDropdowns() {
    const destSelect = document.getElementById('destination');
    const guideSelect = document.getElementById('guide');
    if (!destSelect || !guideSelect) return;

    try {
        const [destData, guideData] = await Promise.all([
            fetchData('destinations'),
            fetchData('tour-guides')
        ]);

        destSelect.innerHTML = '<option value="">Select an attraction</option>' + 
            destData.destinations.map(d => `<option value="${d.id}">${d.name}</option>`).join('');
        
        guideSelect.innerHTML = '<option value="">Select a guide</option>' + 
            guideData.guides.map(g => `<option value="${g.id}">${g.name}</option>`).join('');

        // Pre-select destination if coming from details page
        const preDestId = new URLSearchParams(window.location.search).get('dest');
        if (preDestId) destSelect.value = preDestId;

    } catch (error) {
        console.error('Error loading dropdowns:', error);
    }
}

function setupBookingForm() {
    const form = document.getElementById('booking-form');
    if (!form) return;

    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        const responseEl = document.getElementById('form-response');
        
        const formData = {
            name: document.getElementById('name').value,
            email: document.getElementById('email').value,
            destination_id: document.getElementById('destination').value,
            tour_guide_id: document.getElementById('guide').value,
            visit_date: document.getElementById('visit_date').value,
            message: document.getElementById('message').value
        };

        try {
            const response = await fetch(`${API_BASE_URL}/bookings`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(formData)
            });

            if (response.ok) {
                responseEl.innerHTML = '<p style="color: #4caf50;">Booking request sent successfully!</p>';
                form.reset();
            } else {
                throw new Error('Failed to submit');
            }
        } catch (error) {
            responseEl.innerHTML = '<p style="color: #f44336;">Error sending request. Please try again.</p>';
        }
    });
}
