<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Dhafra Environmental Sentinel | Tatweer Hackathon – Track 1</title>
<link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Crect width='64' height='64' rx='32' fill='%23174b38'/%3E%3Cpath d='M46 15C28 16 17 24 17 38c0 7 5 12 12 12 14 0 21-17 17-35Z' fill='none' stroke='%23e7c58c' stroke-width='4' stroke-linecap='round'/%3E%3Cpath d='M14 49c8-11 16-18 28-26' fill='none' stroke='%23e7c58c' stroke-width='3' stroke-linecap='round'/%3E%3C/svg%3E">

<style>
* {
    box-sizing: border-box;
}

:root {
    --green: #174b38;
    --green-light: #23734e;
    --gold: #c69b55;
    --cream: #f6f5ef;
    --text: #26372c;
    --muted: #68766d;
}

html {
    scroll-behavior: smooth;
}

body {
    margin: 0;
    font-family: Arial, sans-serif;
    background: var(--cream);
    color: var(--text);
    line-height: 1.6;
}

a {
    text-decoration: none;
    color: inherit;
}

button {
    font-family: inherit;
}

/* Navigation */

.navbar {
    background: #fff;
    padding: 17px 7%;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 20px;
    position: sticky;
    top: 0;
    z-index: 100;
    box-shadow: 0 2px 12px rgba(0,0,0,.06);
}

.brand {
    display: flex;
    align-items: center;
    gap: 12px;
}

.hackathon-label {
    display: block;
    margin-bottom: 3px;
    color: var(--gold);
    font-size: 9px;
    font-weight: bold;
    letter-spacing: 1.2px;
    line-height: 1.3;
}

.brand-icon {
    width: 43px;
    height: 43px;
    border-radius: 50%;
    background: var(--green);
    color: white;
    display: grid;
    place-items: center;
    font-size: 22px;
}

.brand-icon svg {
    width: 27px;
    height: 27px;
    display: block;
}

.brand-name {
    color: var(--green);
    font-size: 17px;
    font-weight: bold;
    line-height: 1.3;
}

.brand-name small {
    display: block;
    font-size: 10px;
    color: var(--muted);
    letter-spacing: 1.5px;
    font-weight: normal;
}

.nav-links {
    display: flex;
    align-items: center;
    gap: 28px;
    font-size: 14px;
    font-weight: bold;
}

.nav-links a:hover {
    color: var(--green-light);
}

.nav-report {
    background: var(--green);
    color: white !important;
    padding: 11px 19px;
    border-radius: 5px;
}

/* Hero */

.hero {
    min-height: 570px;
    background:
        linear-gradient(90deg, rgba(12,39,29,.88), rgba(12,39,29,.45)),
        url('https://images.unsplash.com/photo-1509316785289-025f5b846b35?auto=format&fit=crop&w=2000&q=85')
        center 55% / cover no-repeat;
    display: flex;
    align-items: center;
    padding: 80px 9%;
    color: white;
}

.hero-content {
    max-width: 720px;
}

.eyebrow {
    color: #e7c58c;
    letter-spacing: 3px;
    font-size: 12px;
    font-weight: bold;
    text-transform: uppercase;
}

.hero h1 {
    font-size: clamp(38px, 5vw, 62px);
    line-height: 1.12;
    margin: 18px 0;
    max-width: 680px;
}

.hero p {
    max-width: 570px;
    color: #e1e9e3;
    font-size: 17px;
    margin-bottom: 30px;
}

.primary-button {
    display: inline-block;
    background: var(--gold);
    color: #20372b;
    padding: 14px 25px;
    border-radius: 5px;
    font-weight: bold;
    transition: .2s;
}

.primary-button:hover {
    background: #e0b96f;
    transform: translateY(-2px);
}

/* Intro strip */

.intro-strip {
    background: var(--green);
    color: white;
    padding: 24px 8%;
    text-align: center;
}

.intro-strip p {
    margin: 0;
    font-size: 16px;
}

/* General sections */

.section {
    padding: 75px 8%;
}

.section-heading {
    text-align: center;
    max-width: 700px;
    margin: 0 auto 40px;
}

.section-heading .eyebrow {
    color: var(--green-light);
}

.section-heading h2 {
    color: var(--green);
    font-size: 34px;
    margin: 10px 0;
    line-height: 1.25;
}

.section-heading p {
    color: var(--muted);
    margin: 0;
}

/* Environment cards */

.environment-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 20px;
    max-width: 1250px;
    margin: auto;
}

.environment-card {
    min-height: 280px;
    border-radius: 12px;
    overflow: hidden;
    position: relative;
    background-size: cover;
    background-position: center;
    display: flex;
    align-items: end;
    box-shadow: 0 5px 18px rgba(0,0,0,.08);
}

.environment-card::before {
    content: "";
    position: absolute;
    inset: 0;
    background: linear-gradient(transparent 15%, rgba(9,35,24,.88));
    transition: .3s;
}

.environment-card:hover::before {
    background: linear-gradient(transparent 5%, rgba(9,35,24,.96));
}

.environment-card-content {
    position: relative;
    z-index: 1;
    color: white;
    padding: 22px;
}

.environment-card h3 {
    font-size: 21px;
    margin: 0 0 6px;
}

.environment-card p {
    font-size: 13px;
    margin: 0;
    color: #e5ece7;
}

.coast {
    background-image: url('https://images.unsplash.com/photo-1500375592092-40eb2168fd21?auto=format&fit=crop&w=700&q=80');
}

.wildlife {
    background-image: url('D4.png');
    background-position: center;
    background-size: cover;
}

.water {
    background-image: url('https://images.unsplash.com/photo-1439405326854-014607f694d7?auto=format&fit=crop&w=700&q=80');
}

.desert {
    background-image: url('https://images.unsplash.com/photo-1473580044384-7ba9967e16a0?auto=format&fit=crop&w=700&q=80');
}

/* Community message */

.community {
    background: #e8eee6;
    padding: 65px 8%;
    text-align: center;
}

.community h2 {
    color: var(--green);
    font-size: 32px;
    margin: 0 0 12px;
}

.community p {
    max-width: 720px;
    margin: auto;
    color: #5c6b61;
}

/* Reporting section */

.report-section {
    padding: 80px 8%;
    background: #f6f5ef;
}

.report-layout {
    max-width: 1150px;
    margin: auto;
    display: grid;
    grid-template-columns: .85fr 1.15fr;
    gap: 45px;
    align-items: start;
}

.report-info {
    padding-top: 25px;
}

.report-info .eyebrow {
    color: var(--green-light);
}

.report-info h2 {
    font-size: 38px;
    color: var(--green);
    line-height: 1.2;
    margin: 12px 0 18px;
}

.report-info > p {
    color: var(--muted);
}

.steps {
    margin-top: 30px;
}

.step {
    display: flex;
    gap: 15px;
    margin-bottom: 22px;
    align-items: flex-start;
}

.step-number {
    flex-shrink: 0;
    width: 36px;
    height: 36px;
    background: #e0e9df;
    color: var(--green);
    border-radius: 50%;
    display: grid;
    place-items: center;
    font-weight: bold;
}

.step h3 {
    margin: 0 0 3px;
    font-size: 16px;
}

.step p {
    margin: 0;
    color: var(--muted);
    font-size: 14px;
}

.form-card {
    background: white;
    padding: 32px;
    border-radius: 12px;
    box-shadow: 0 8px 30px rgba(0,0,0,.07);
}

.form-card h2 {
    color: var(--green);
    margin: 0 0 7px;
    font-size: 25px;
}

.form-subtitle {
    color: var(--muted);
    margin: 0 0 25px;
    font-size: 14px;
}

.form-group {
    margin-bottom: 19px;
}

label {
    display: block;
    font-weight: bold;
    margin-bottom: 7px;
    font-size: 14px;
}

input, select, textarea {
    width: 100%;
    padding: 13px;
    border: 1px solid #ccd6ce;
    border-radius: 6px;
    font-size: 15px;
    font-family: inherit;
    background: white;
    color: var(--text);
}

input:focus, select:focus, textarea:focus {
    outline: none;
    border-color: var(--green-light);
    box-shadow: 0 0 0 3px rgba(35,115,78,.10);
}

textarea {
    min-height: 125px;
    resize: vertical;
}

.coordinate-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 15px;
}

.optional {
    color: var(--muted);
    font-size: 12px;
    font-weight: normal;
}

.submit-button {
    width: 100%;
    background: var(--green-light);
    color: white;
    border: none;
    padding: 15px 20px;
    border-radius: 6px;
    font-size: 16px;
    font-weight: bold;
    cursor: pointer;
    transition: .2s;
}

.submit-button:hover {
    background: var(--green);
}

.submit-button:disabled {
    opacity: .6;
    cursor: not-allowed;
}

#result {
    display: none;
    padding: 15px;
    margin-top: 20px;
    border-radius: 6px;
    line-height: 1.5;
    overflow-wrap: anywhere;
}

.success {
    display: block !important;
    background: #e4f5e9;
    color: #176337;
}

.error {
    display: block !important;
    background: #fde9e7;
    color: #a12b25;
}

/* Closing banner */

.closing-banner {
    background: var(--green);
    color: white;
    text-align: center;
    padding: 60px 8%;
}

.closing-banner h2 {
    font-size: 31px;
    margin: 0 0 10px;
}

.closing-banner p {
    color: #d5e8dc;
    margin: 0;
}

/* Footer */

footer {
    background: #102f23;
    color: #d5e0d8;
    padding: 28px 8%;
    text-align: center;
    font-size: 13px;
}

footer strong {
    color: white;
}

@media(max-width: 950px) {
    .environment-grid {
        grid-template-columns: repeat(2, 1fr);
    }

    .report-layout {
        grid-template-columns: 1fr;
        gap: 25px;
    }

    .report-info {
        padding-top: 0;
    }
}

@media(max-width: 650px) {
    .navbar {
        padding: 14px 5%;
    }

    .brand-icon svg {
    width: 27px;
    height: 27px;
    display: block;
}

.brand-name {
        font-size: 14px;
    }

    .nav-links {
        gap: 12px;
        font-size: 12px;
    }

    .nav-links a:not(.nav-report) {
        display: none;
    }

    .nav-report {
        padding: 9px 12px;
    }

    .hero {
        min-height: 480px;
        padding: 65px 7%;
    }

    .hero p {
        font-size: 15px;
    }

    .section,
    .report-section {
        padding: 55px 6%;
    }

    .section-heading h2,
    .community h2 {
        font-size: 27px;
    }

    .environment-grid {
        gap: 12px;
    }

    .environment-card {
        min-height: 220px;
    }

    .environment-card-content {
        padding: 14px;
    }

    .environment-card h3 {
        font-size: 17px;
    }

    .environment-card p {
        font-size: 12px;
    }

    .form-card {
        padding: 23px 18px;
    }

    .coordinate-grid {
        grid-template-columns: 1fr;
        gap: 0;
    }
}
</style>
</head>

<body id="top">

<!-- Navigation -->

<nav class="navbar">

    <a href="#top" class="brand" aria-label="Dhafra Environmental Sentinel home">
        <div class="brand-icon" aria-hidden="true">
            <svg viewBox="0 0 64 64" role="img" focusable="false">
                <path d="M48 10C28 12 15 22 15 39c0 9 6 15 15 15 17 0 25-21 18-44Z"
                      fill="none" stroke="#e7c58c" stroke-width="4"
                      stroke-linecap="round" stroke-linejoin="round"/>
                <path d="M12 53c9-13 18-22 34-32" fill="none"
                      stroke="#e7c58c" stroke-width="3" stroke-linecap="round"/>
            </svg>
        </div>

        <div class="brand-name">
            <span class="hackathon-label">TATWEER HACKATHON · TRACK 1: ENVIRONMENT</span>
            DHAFRA ENVIRONMENTAL SENTINEL
            <small>AL DHAFRA · ABU DHABI</small>
        </div>
    </a>

    <div class="nav-links">
        <a href="#top">Overview</a>
        <a href="#environment">Environmental Insights</a>
        <a href="#report" class="nav-report">Submit Observation</a>
    </div>

</nav>

<!-- Hero -->

<section class="hero">

    <div class="hero-content">

        <div class="eyebrow">AL DHAFRA · ABU DHABI</div>

        <h1>Dhafra Environmental Sentinel</h1>

        <p>
            An AI-assisted environmental intelligence and response platform for Al Dhafra.
            Bringing community observations and environmental concerns into a clearer
            reporting and review process.
        </p>

        <a href="#report" class="primary-button">
            Submit an Environmental Observation →
        </a>

    </div>

</section>

<div class="intro-strip">
    <p>
        Every observation matters. Every report helps build a healthier Al Dhafra.
    </p>
</div>

<!-- Environment -->

<section class="section" id="environment">

    <div class="section-heading">

        <div class="eyebrow">OUR NATURAL HERITAGE</div>

        <h2>One Region. Many Environments to Protect.</h2>

        <p>
            Al Dhafra is home to diverse landscapes and ecosystems.
            Help us look after the places that make this region special.
        </p>

    </div>

    <div class="environment-grid">

        <article class="environment-card coast">
            <div class="environment-card-content">
                <h3>Coastline & Marine Life</h3>
                <p>Protecting beaches, coastal waters and marine habitats.</p>
            </div>
        </article>

        <article class="environment-card wildlife">
            <div class="environment-card-content">
                <h3>Wildlife</h3>
                <p>Supporting the protection of native wildlife and biodiversity.</p>
            </div>
        </article>

        <article class="environment-card water">
            <div class="environment-card-content">
                <h3>Water Resources</h3>
                <p>Encouraging awareness of water quality and conservation.</p>
            </div>
        </article>

        <article class="environment-card desert">
            <div class="environment-card-content">
                <h3>Desert & Habitats</h3>
                <p>Preserving the natural beauty of our desert environment.</p>
            </div>
        </article>

    </div>

</section>

<!-- Community Mission -->

<section class="community" id="about">

    <h2>A Stronger Environment Starts With Us.</h2>

    <p>
        Residents and visitors can play an important role in protecting
        Al Dhafra. By reporting environmental concerns, we can help
        bring observations to the attention of the people responsible
        for reviewing them.
    </p>

</section>

<!-- Reporting Form -->

<section class="report-section" id="report">

    <div class="report-layout">

        <div class="report-info">

            <div class="eyebrow">COMMUNITY ENVIRONMENTAL REPORTING</div>

            <h2>Your Observation Can Make a Difference.</h2>

            <p>
                Have you noticed waste, pollution, wildlife concerns
                or another environmental issue in Al Dhafra?
                Share the details through our reporting system.
            </p>

            <div class="steps">

                <div class="step">
                    <div class="step-number">1</div>
                    <div>
                        <h3>Observe</h3>
                        <p>Notice an environmental concern in your area.</p>
                    </div>
                </div>

                <div class="step">
                    <div class="step-number">2</div>
                    <div>
                        <h3>Report</h3>
                        <p>Provide the details and location using the form.</p>
                    </div>
                </div>

                <div class="step">
                    <div class="step-number">3</div>
                    <div>
                        <h3>Review</h3>
                        <p>Your report is recorded for administrator review.</p>
                    </div>
                </div>

            </div>

        </div>

        <section class="form-card">

            <h2>Submit a Report</h2>

            <p class="form-subtitle">
                Share an environmental concern with Dhafra Environmental Sentinel.
                Fields marked * are required.
            </p>

            <form id="reportForm">

                <div class="form-group">
                    <label for="reporter_name">
                        Your Name <span class="optional">(Optional)</span>
                    </label>

                    <input
                        type="text"
                        id="reporter_name"
                        maxlength="150"
                        placeholder="Enter your name"
                    >
                </div>

                <div class="form-group">
                    <label for="category">Concern Category *</label>

                    <select id="category" required>
    <option value="">Select a category</option>

    <optgroup label="General Environmental Concerns">
        <option value="pollution">Pollution</option>
        <option value="waste">Waste</option>
        <option value="wildlife">Wildlife</option>
        <option value="water">Water</option>
        <option value="habitat">Habitat</option>
        <option value="other">Other</option>
    </optgroup>

    <optgroup label="Oil & Gas Environmental Risks">
        <option value="accidental_release">Accidental Releases or Leaks</option>
        <option value="produced_water">Produced Water & Wastewater</option>
        <option value="soil_groundwater">Soil & Groundwater</option>
        <option value="air_emissions">Air Emissions & Flaring</option>
        <option value="pipeline_transport">Pipelines, Transport & Storage</option>
        <option value="industrial_waste">Industrial Waste & Habitat Pressure</option>
    </optgroup>
</select>                </div>

                <div class="form-group">
                    <label for="title">Report Title *</label>

                    <input
                        type="text"
                        id="title"
                        maxlength="200"
                        required
                        placeholder="Briefly describe the concern"
                    >
                </div>

                <div class="form-group">
                    <label for="description">Description *</label>

                    <textarea
                        id="description"
                        required
                        placeholder="Describe what you observed..."
                    ></textarea>
                </div>

                <div class="form-group">
                    <label for="location">
                        Location <span class="optional">(Optional)</span>
                    </label>

                    <input
                        type="text"
                        id="location"
                        maxlength="255"
                        placeholder="Area or nearby landmark"
                    >
                </div>

                <div class="coordinate-grid">

                    <div class="form-group">
                        <label for="latitude">
                            Latitude <span class="optional">(Optional)</span>
                        </label>

                        <input
                            type="number"
                            id="latitude"
                            step="any"
                            placeholder="Latitude"
                        >
                    </div>

                    <div class="form-group">
                        <label for="longitude">
                            Longitude <span class="optional">(Optional)</span>
                        </label>

                        <input
                            type="number"
                            id="longitude"
                            step="any"
                            placeholder="Longitude"
                        >
                    </div>

                </div>

                <button
                    type="submit"
                    id="submitButton"
                    class="submit-button"
                >
                    Submit Environmental Report →
                </button>

            </form>

            <div id="result" role="status" aria-live="polite"></div>

        </section>

    </div>

</section>

<!-- Closing Message -->

<section class="closing-banner">

    <h2>Let's Protect What Makes Dhafra Special.</h2>

    <p>
        A shared responsibility. A healthier environment.
        A better future for generations to come.
    </p>

</section>

<footer>

    <strong>Dhafra Environmental Sentinel</strong>

    <p>Al Dhafra · Abu Dhabi · United Arab Emirates</p>

    <p>Protecting our natural environment, together.</p>

</footer>

<script>

const form = document.getElementById('reportForm');
const result = document.getElementById('result');
const submitButton = document.getElementById('submitButton');

form.addEventListener('submit', async function(event) {

    event.preventDefault();

    result.className = '';
    result.style.display = 'none';

    const latitudeValue = document.getElementById('latitude').value.trim();
    const longitudeValue = document.getElementById('longitude').value.trim();

    if ((latitudeValue === '') !== (longitudeValue === '')) {

        result.textContent =
            'Please enter both latitude and longitude, or leave both empty.';

        result.className = 'error';
        return;
    }

    const reportData = {
        reporter_name: document.getElementById('reporter_name').value.trim(),
        category: document.getElementById('category').value,
        title: document.getElementById('title').value.trim(),
        description: document.getElementById('description').value.trim(),
        location: document.getElementById('location').value.trim(),
        latitude: latitudeValue === '' ? null : Number(latitudeValue),
        longitude: longitudeValue === '' ? null : Number(longitudeValue)
    };

    submitButton.disabled = true;
    submitButton.textContent = 'Submitting...';

    try {

        const response = await fetch('api/reports/create.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(reportData)
        });

        const data = await response.json();

        if (!response.ok || !data.success) {
            throw new Error(data.message || 'Unable to submit report.');
        }

        result.textContent = data.message +
            (data.data && data.data.report_code
                ? ' Reference: ' + data.data.report_code
                : '');

        result.className = 'success';
        form.reset();

    } catch (error) {

        result.textContent = error.message ||
            'Unable to connect to the reporting service.';

        result.className = 'error';

    } finally {

        submitButton.disabled = false;
        submitButton.textContent = 'Submit Environmental Report →';

    }

});

</script>

</body>
</html>
