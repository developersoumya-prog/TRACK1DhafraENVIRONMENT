<?php
require_once '../auth.php';
requireAdmin();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="icon" type="image/svg+xml"
href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'%3E%3Crect width='100' height='100' rx='22' fill='%23174b38'/%3E%3Cpath d='M50 78V43M50 55C25 55 20 35 22 20C43 20 55 32 50 55ZM50 47C51 25 67 15 83 17C83 37 70 49 50 47Z' fill='%23ffffff'/%3E%3C/svg%3E">
<title>Admin Dashboard | Dhafra Environmental Sentinel</title>

<style>
* {
    box-sizing: border-box;
}

body {
    margin: 0;
    font-family: Arial, sans-serif;
    background: #f3f6f1;
    color: #26372c;
}

header {
    background: #174b38;
    color: white;
    padding: 22px 5%;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 15px;
}

header h2 {
    margin: 0;
}

header p {
    margin-bottom: 0;
}

button {
    padding: 10px 16px;
    border: 0;
    border-radius: 5px;
    cursor: pointer;
    background: #23734e;
    color: white;
    white-space: nowrap;
}

button:disabled {
    opacity: .6;
    cursor: not-allowed;
}

.logout {
    background: #a83e35;
}

main {
    max-width: 1400px;
    margin: 30px auto;
    padding: 0 25px;
}

.stats {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 15px;
    margin-bottom: 25px;
}

.stat-card,
.reports-card {
    background: white;
    padding: 22px;
    border-radius: 9px;
    box-shadow: 0 3px 12px rgba(0,0,0,.04);
}

.stat-card h3 {
    margin: 0 0 12px;
    color: #68766d;
    font-size: 14px;
}

.stat-card strong {
    font-size: 27px;
    color: #174b38;
}

.reports-card h2 {
    margin: 4px 0 22px;
}

.filters {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    margin: 20px 0 22px;
}

.filters input {
    flex: 2;
    min-width: 220px;
    padding: 10px;
    border: 1px solid #ccd6ce;
    border-radius: 5px;
}

.filters select,
select {
    padding: 9px;
    border: 1px solid #ccd6ce;
    border-radius: 5px;
    background: white;
}

.filters select {
    min-width: 150px;
}

.table-wrap {
    overflow-x: auto;
    border-radius: 6px;
}

table {
    width: 100%;
    border-collapse: collapse;
    min-width: 1100px;
}

th,
td {
    padding: 15px 12px;
    border-bottom: 1px solid #e4e9e4;
    text-align: left;
    vertical-align: middle;
    line-height: 1.45;
}

th {
    background: #f1f5f1;
    color: #174b38;
    font-size: 14px;
    white-space: nowrap;
}

td {
    font-size: 14px;
}

tbody tr:hover {
    background: #fafcf9;
}

.category-cell {
    min-width: 165px;
    font-weight: 600;
    color: #315f48;
}

.title-cell {
    min-width: 180px;
}

.location-cell {
    min-width: 170px;
}

.date-cell {
    min-width: 155px;
    white-space: nowrap;
    font-size: 13px;
}

.status-cell {
    min-width: 115px;
    white-space: nowrap;
}

.action-cell {
    min-width: 225px;
}

.action-controls {
    display: flex;
    align-items: center;
    gap: 7px;
    margin-top: 7px;
}

.action-controls select {
    flex: 1;
    min-width: 0;
    width: 120px;
    font-size: 13px;
}

.action-controls button {
    padding: 9px 12px;
    font-size: 13px;
}

.view-button {
    background: #315f85;
    padding: 9px 13px;
    font-size: 13px;
}

#message {
    margin: 15px 0;
    padding: 12px;
    display: none;
    border-radius: 5px;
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

.pagination {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 12px;
    margin-top: 22px;
}

.pagination-info {
    color: #68766d;
    font-size: 14px;
}

.pagination-buttons {
    display: flex;
    align-items: center;
    gap: 10px;
}

#pageInfo {
    font-weight: bold;
    color: #174b38;
}

.modal {
    display: none;
    position: fixed;
    z-index: 1000;
    inset: 0;
    background: rgba(0,0,0,.55);
    padding: 20px;
    overflow-y: auto;
    align-items: center;
    justify-content: center;
}

.modal.show {
    display: flex;
}

.modal-content {
    background: white;
    width: 100%;
    max-width: 650px;
    border-radius: 12px;
    padding: 25px;
    position: relative;
    max-height: 90vh;
    overflow-y: auto;
}

.modal-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 10px;
    border-bottom: 1px solid #e4e9e4;
    padding-bottom: 15px;
    margin-bottom: 15px;
}

.modal-header h2 {
    margin: 0;
    color: #174b38;
}

.close-button {
    background: #e9eeee;
    color: #26372c;
    font-size: 20px;
    padding: 5px 12px;
}

.detail-item {
    padding: 12px 0;
    border-bottom: 1px solid #edf0ed;
}

.detail-item strong {
    display: block;
    color: #68766d;
    font-size: 13px;
    margin-bottom: 6px;
}

.detail-item span {
    display: block;
    overflow-wrap: anywhere;
    line-height: 1.5;
}

#detailDescription {
    white-space: pre-wrap;
}

@media(max-width: 750px) {
    main {
        padding: 0 15px;
    }

    .stats {
        grid-template-columns: repeat(2, 1fr);
    }

    .reports-card {
        padding: 15px;
    }
}

@media(max-width: 450px) {
    .stats {
        grid-template-columns: 1fr;
    }

    .pagination {
        align-items: flex-start;
    }

    .pagination-buttons {
        width: 100%;
        justify-content: space-between;
    }
}
</style>
</head>

<body>

<header>
    <div>
        <h2>Dhafra Environmental Sentinel</h2>
        <p>Administrator Dashboard</p>
    </div>

    <button class="logout" id="logoutButton">Logout</button>
</header>

<main>

    <h2>Environmental Reports Overview</h2>

    <section class="stats">

        <div class="stat-card">
            <h3>Total Matching Reports</h3>
            <strong id="totalReports">0</strong>
        </div>

        <div class="stat-card">
            <h3>Submitted (Current Page)</h3>
            <strong id="submittedCount">0</strong>
        </div>

        <div class="stat-card">
            <h3>Under Review (Current Page)</h3>
            <strong id="reviewCount">0</strong>
        </div>

        <div class="stat-card">
            <h3>Resolved (Current Page)</h3>
            <strong id="resolvedCount">0</strong>
        </div>

    </section>

    <div id="message" role="status" aria-live="polite"></div>

    <section class="reports-card">

        <h2>Environmental Reports</h2>

        <div class="filters">

            <input
                type="text"
                id="searchInput"
                placeholder="Search reference, title, reporter or location..."
                aria-label="Search reports"
                maxlength="100"
            >

            <select id="categoryFilter" aria-label="Filter by category">
                <option value="">All Categories</option>

                <option value="pollution">Pollution</option>
                <option value="waste">Waste</option>
                <option value="wildlife">Wildlife</option>
                <option value="water">Water</option>
                <option value="habitat">Habitat</option>
                <option value="other">Other</option>

                <option value="accidental_release">Accidental Releases or Leaks</option>
                <option value="produced_water">Produced Water & Wastewater</option>
                <option value="soil_groundwater">Soil & Groundwater</option>
                <option value="air_emissions">Air Emissions & Flaring</option>
                <option value="pipeline_transport">Pipelines, Transport & Storage</option>
                <option value="industrial_waste">Industrial Waste & Habitat Pressure</option>
            </select>

            <select id="statusFilter" aria-label="Filter by status">
                <option value="">All Statuses</option>
                <option value="submitted">Submitted</option>
                <option value="under_review">Under Review</option>
                <option value="in_progress">In Progress</option>
                <option value="resolved">Resolved</option>
                <option value="rejected">Rejected</option>
            </select>

            <button id="filterButton">Apply Filters</button>

            <button id="resetButton" style="background:#68766d">
                Reset
            </button>

        </div>

        <div class="table-wrap">

            <table>
                <thead>
                    <tr>
                        <th>Reference</th>
                        <th>Category</th>
                        <th>Title</th>
                        <th>Location</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody id="reportRows">
                    <tr>
                        <td colspan="7">Loading reports...</td>
                    </tr>
                </tbody>
            </table>

        </div>

        <div class="pagination">

            <div class="pagination-info" id="paginationSummary">
                Loading...
            </div>

            <div class="pagination-buttons">
                <button id="previousButton" disabled>Previous</button>
                <span id="pageInfo">Page 1 of 1</span>
                <button id="nextButton" disabled>Next</button>
            </div>

        </div>

    </section>

</main>

<!-- Report Details Modal -->

<div class="modal" id="reportModal"
     role="dialog"
     aria-modal="true"
     aria-labelledby="modalTitle">

    <div class="modal-content">

        <div class="modal-header">
            <h2 id="modalTitle">Report Details</h2>

            <button
                class="close-button"
                id="closeModal"
                aria-label="Close"
            >&times;</button>
        </div>

        <div class="detail-item">
            <strong>Reference Number</strong>
            <span id="detailCode"></span>
        </div>

        <div class="detail-item">
            <strong>Reporter Name</strong>
            <span id="detailReporter"></span>
        </div>

        <div class="detail-item">
            <strong>Category</strong>
            <span id="detailCategory"></span>
        </div>

        <div class="detail-item">
            <strong>Title</strong>
            <span id="detailTitle"></span>
        </div>

        <div class="detail-item">
            <strong>Description</strong>
            <span id="detailDescription"></span>
        </div>

        <div class="detail-item">
            <strong>Location</strong>
            <span id="detailLocation"></span>
        </div>

        <div class="detail-item">
            <strong>Coordinates</strong>
            <span id="detailCoordinates"></span>
        </div>

        <div class="detail-item">
            <strong>Current Status</strong>
            <span id="detailStatus"></span>
        </div>

        <div class="detail-item">
            <strong>Submitted On</strong>
            <span id="detailCreated"></span>
        </div>

        <div class="detail-item">
            <strong>Last Updated</strong>
            <span id="detailUpdated"></span>
        </div>

    </div>
</div>

<script>

const message = document.getElementById('message');
const modal = document.getElementById('reportModal');

let cachedReports = [];
let currentPage = 1;
const perPage = 10;

let totalPages = 1;
let totalRecords = 0;

// Category labels

const categoryLabels = {
    pollution: 'Pollution',
    waste: 'Waste',
    wildlife: 'Wildlife',
    water: 'Water',
    habitat: 'Habitat',
    other: 'Other',

    accidental_release: 'Accidental Releases or Leaks',
    produced_water: 'Produced Water & Wastewater',
    soil_groundwater: 'Soil & Groundwater',
    air_emissions: 'Air Emissions & Flaring',
    pipeline_transport: 'Pipelines, Transport & Storage',
    industrial_waste: 'Industrial Waste & Habitat Pressure'
};

// Status labels

function formatStatus(status) {

    const labels = {
        submitted: 'Submitted',
        under_review: 'Under Review',
        in_progress: 'In Progress',
        resolved: 'Resolved',
        rejected: 'Rejected'
    };

    return labels[status] || status || '-';
}

function formatCategory(category) {
    return categoryLabels[category] || category || '-';
}

function showMessage(text, type) {
    message.textContent = text;
    message.className = type;
}

function setDetail(id, value) {
    document.getElementById(id).textContent = value ?? '-';
}

// View report details

function viewReport(report) {

    setDetail('detailCode', report.report_code);
    setDetail('detailReporter', report.reporter_name);
    setDetail('detailCategory', formatCategory(report.category));
    setDetail('detailTitle', report.title);
    setDetail('detailDescription', report.description);
    setDetail('detailLocation', report.location);

    setDetail(
        'detailCoordinates',
        report.latitude != null && report.longitude != null
            ? report.latitude + ', ' + report.longitude
            : '-'
    );

    setDetail('detailStatus', formatStatus(report.status));
    setDetail('detailCreated', report.created_at);
    setDetail('detailUpdated', report.updated_at);

    modal.classList.add('show');
    document.getElementById('closeModal').focus();
}

function closeModal() {
    modal.classList.remove('show');
}

document.getElementById('closeModal')
    .addEventListener('click', closeModal);

modal.addEventListener('click', event => {
    if (event.target === modal) {
        closeModal();
    }
});

document.addEventListener('keydown', event => {
    if (event.key === 'Escape' && modal.classList.contains('show')) {
        closeModal();
    }
});

// Render report table

function renderReports(reports) {

    const rows = document.getElementById('reportRows');
    rows.replaceChildren();

    if (reports.length === 0) {

        const tr = document.createElement('tr');
        const td = document.createElement('td');

        td.colSpan = 7;
        td.textContent = 'No matching reports found.';

        tr.appendChild(td);
        rows.appendChild(tr);

        return;
    }

    reports.forEach(report => {

        const tr = document.createElement('tr');

        function addCell(value, className = '') {

            const td = document.createElement('td');
            td.textContent = value ?? '-';

            if (className) {
                td.className = className;
            }

            tr.appendChild(td);
            return td;
        }

        addCell(report.report_code);
        addCell(formatCategory(report.category), 'category-cell');
        addCell(report.title, 'title-cell');
        addCell(report.location, 'location-cell');
        addCell(report.created_at, 'date-cell');
        addCell(formatStatus(report.status), 'status-cell');

        const actionCell = document.createElement('td');
        actionCell.className = 'action-cell';

        // View Details

        const viewButton = document.createElement('button');
        viewButton.textContent = 'View Details';
        viewButton.className = 'view-button';

        viewButton.addEventListener('click', () => {
            viewReport(report);
        });

        actionCell.appendChild(viewButton);

        // Status controls

        const actionControls = document.createElement('div');
        actionControls.className = 'action-controls';

        const select = document.createElement('select');
        select.setAttribute('aria-label', 'Change report status');

        [
            'submitted',
            'under_review',
            'in_progress',
            'resolved',
            'rejected'
        ].forEach(status => {

            const option = document.createElement('option');
            option.value = status;
            option.textContent = formatStatus(status);

            select.appendChild(option);
        });

        select.value = report.status;

        // Update Status Button

        const updateButton = document.createElement('button');
        updateButton.textContent = 'Update';

        updateButton.addEventListener('click', async () => {

            updateButton.disabled = true;

            try {

                const updateResponse = await fetch(
                    '../api/admin/update-report-status.php',
                    {
                        method: 'PATCH',
                        credentials: 'same-origin',
                        headers: {
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify({
                            report_id: report.id,
                            status: select.value
                        })
                    }
                );

                const result = await updateResponse.json();

                if (!updateResponse.ok || !result.success) {
                    throw new Error(
                        result.message || 'Update failed.'
                    );
                }

                showMessage(
                    'Report status updated successfully.',
                    'success'
                );

                await loadReports();

            } catch (error) {

                showMessage(error.message, 'error');

            } finally {

                updateButton.disabled = false;
            }
        });

        actionControls.appendChild(select);
        actionControls.appendChild(updateButton);

        actionCell.appendChild(actionControls);

        tr.appendChild(actionCell);
        rows.appendChild(tr);
    });
}

// Update pagination display

function updatePagination() {

    document.getElementById('pageInfo').textContent =
        `Page ${currentPage} of ${totalPages}`;

    document.getElementById('paginationSummary').textContent =
        `${totalRecords} matching report(s) found`;

    document.getElementById('previousButton').disabled =
        currentPage <= 1;

    document.getElementById('nextButton').disabled =
        currentPage >= totalPages;
}

// Load reports using server-side search and filters

async function loadReports() {

    const rows = document.getElementById('reportRows');

    rows.replaceChildren();

    const loadingRow = document.createElement('tr');
    const loadingCell = document.createElement('td');

    loadingCell.colSpan = 7;
    loadingCell.textContent = 'Loading reports...';

    loadingRow.appendChild(loadingCell);
    rows.appendChild(loadingRow);

    document.getElementById('filterButton').disabled = true;
    document.getElementById('resetButton').disabled = true;

    try {

        const params = new URLSearchParams();

        params.set('page', currentPage);
        params.set('limit', perPage);

        const searchTerm =
            document.getElementById('searchInput').value.trim();

        const category =
            document.getElementById('categoryFilter').value;

        const status =
            document.getElementById('statusFilter').value;

        if (searchTerm !== '') {
            params.set('search', searchTerm);
        }

        if (category !== '') {
            params.set('category', category);
        }

        if (status !== '') {
            params.set('status', status);
        }

        const response = await fetch(
            '../api/reports/list.php?' + params.toString(),
            {
                credentials: 'same-origin'
            }
        );

        const data = await response.json();

        if (!response.ok || !data.success) {
            throw new Error(
                data.message || 'Unable to load reports.'
            );
        }

        const pagination = data.data.pagination || {};

        // Handle a page that no longer exists after an update

        const newTotalPages = Number(pagination.total_pages) || 0;

        if (newTotalPages > 0 && currentPage > newTotalPages) {
            currentPage = newTotalPages;
            await loadReports();
            return;
        }

        totalPages = Math.max(newTotalPages, 1);
        totalRecords = Number(pagination.total_records) || 0;

        cachedReports = data.data.reports || [];

        // Dashboard statistics

        document.getElementById('totalReports').textContent =
            totalRecords;

        document.getElementById('submittedCount').textContent =
            cachedReports.filter(
                report => report.status === 'submitted'
            ).length;

        document.getElementById('reviewCount').textContent =
            cachedReports.filter(
                report => report.status === 'under_review'
            ).length;

        document.getElementById('resolvedCount').textContent =
            cachedReports.filter(
                report => report.status === 'resolved'
            ).length;

        renderReports(cachedReports);
        updatePagination();

    } catch (error) {

        cachedReports = [];

        rows.replaceChildren();

        const tr = document.createElement('tr');
        const td = document.createElement('td');

        td.colSpan = 7;
        td.textContent = error.message;

        tr.appendChild(td);
        rows.appendChild(tr);

        showMessage(error.message, 'error');

    } finally {

        document.getElementById('filterButton').disabled = false;
        document.getElementById('resetButton').disabled = false;
    }
}

// Apply Filters

function applyFilters() {
    currentPage = 1;
    loadReports();
}

document.getElementById('filterButton')
    .addEventListener('click', applyFilters);

// Reset Filters

document.getElementById('resetButton')
    .addEventListener('click', () => {

        document.getElementById('searchInput').value = '';
        document.getElementById('categoryFilter').value = '';
        document.getElementById('statusFilter').value = '';

        currentPage = 1;
        loadReports();
    });

// Search using Enter

document.getElementById('searchInput')
    .addEventListener('keydown', event => {

        if (event.key === 'Enter') {
            applyFilters();
        }
    });

// Previous Page

document.getElementById('previousButton')
    .addEventListener('click', () => {

        if (currentPage > 1) {
            currentPage--;
            loadReports();
        }
    });

// Next Page

document.getElementById('nextButton')
    .addEventListener('click', () => {

        if (currentPage < totalPages) {
            currentPage++;
            loadReports();
        }
    });

// Logout

document.getElementById('logoutButton')
    .addEventListener('click', async () => {

        const logoutButton = document.getElementById('logoutButton');

        logoutButton.disabled = true;

        try {

            const response = await fetch('../api/admin/logout.php', {
                method: 'POST',
                credentials: 'same-origin',
                headers: {
                    'Accept': 'application/json'
                }
            });

            const result = await response.json();

            if (!response.ok || !result.success) {
                throw new Error(result.message || 'Logout failed.');
            }

            window.location.replace('index.php');

        } catch (error) {

            showMessage(error.message, 'error');

            logoutButton.disabled = false;
        }
    });

// Initial Load

loadReports();

</script>

</body>
</html>
