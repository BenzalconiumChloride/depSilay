<style>
    #uploadArea:hover {
        border-color: #0d6efd !important;
        background-color: #e7f1ff !important;
    }
</style>
<div class="card radius-10">
    <div class="card-body">
        <div class="d-flex align-items-center">
            <div>
                <h5 class="mb-0">Upcoming Events</h5>
            </div>
            <div class="dropdown options ms-auto">
                <button class="btn btn-light" data-bs-toggle="modal" data-bs-target="#addEvent">
                    <i class='bx bx-plus'></i> Add
                </button>
            </div>
        </div>
        <hr>
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Event Date</th>
                        <th>Event Title</th>
                        <th>Date Added</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody id="eventTableBody"></tbody>
            </table>
        </div>
    </div>
</div>


<!-- modals -->
<div class="modal fade" id="addEvent" tabindex="-1" aria-labelledby="addEventLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <h2 class="text-center">Upcoming Event</h2>
                <div class="card border-top border-0 border-4 border-white">
                    <div class="card-body p-5">
                        <form id="eventForm">
                             <div class="col-md-12 mt-2">
                                <label for="eventTitle" class="form-label">Event Title</label>
                                <input type="text" class="form-control" id="eventTitle" name="eventTitle">
                            </div>
                            <div class="col-md-12 mt-2">
                                <label for="eventDate" class="form-label">Event Date</label>
                                <input type="date" class="form-control" id="eventDate" name="eventDate">
                            </div>
                            
                            <div class="modal-footer d-flex justify-content-center">
                                <button type="submit" class="btn btn-light col-12 mx-auto">Save changes</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>


<script src="<?= WEB_ROOT; ?>administrator-page/news-and-updates/js/imagePreview.js"></script>
<script>
let isEditing = false;
let currentEditId = null;

/* ==============================
   LOAD EVENTS
============================== */
async function loadEvent() {
    const res = await fetch('api/fetch-event.php', { credentials:'same-origin' });
    const json = await res.json();
    if (!json.success) return;

    const tbody = document.getElementById('eventTableBody');
    tbody.innerHTML = '';

    json.data.forEach((row, i) => {
        tbody.innerHTML += `
        <tr>
            <td>${i + 1}</td>
            <td>${row.eventDate ?? '-'}</td>
            <td>${row.eventTitle}</td>
            <td>${row.dateAdded}</td>
            <td>
                <a href="#" class="edit-event" data-id="${row.eId}">
                    <i class="bx bx-edit"></i>
                </a>
                <a href="#" class="delete-event ms-3 text-danger" data-id="${row.eId}">
                    <i class="bx bx-trash"></i>
                </a>
            </td>
        </tr>`;
    });
}

/* ==============================
   SUBMIT FORM (ADD / EDIT)
============================== */
document.getElementById('eventForm').addEventListener('submit', async (e) => {
    e.preventDefault();

    const fd = new FormData(e.target);

    if (isEditing) {
        fd.append('eId', currentEditId);
    }

    const url = isEditing ? 'api/edit-event.php' : 'api/add.php';

    const res = await fetch(url, {
        method: 'POST',
        body: fd,
        credentials: 'same-origin'
    });

    const json = await res.json();
    if (!json.success) {
        alert(json.message || 'Failed');
        return;
    }

    alert(json.message);

    e.target.reset();
    isEditing = false;
    currentEditId = null;

    bootstrap.Modal.getInstance(document.getElementById('addEvent')).hide();
    loadEvent();
});

/* ==============================
   TABLE ACTIONS
============================== */
document.getElementById('eventTableBody').addEventListener('click', (e) => {
    e.preventDefault();

    if (e.target.closest('.edit-event')) {
        openEditModal(e.target.closest('.edit-event').dataset.id);
    }

    if (e.target.closest('.delete-event')) {
        deleteEvent(e.target.closest('.delete-event').dataset.id);
    }
});

/* ==============================
   OPEN EDIT MODAL
============================== */
async function openEditModal(id) {
    const res = await fetch(`api/fetch-event.php?id=${id}`, { credentials:'same-origin' });
    const json = await res.json();

    if (!json.success || !json.data) {
        alert('Failed to load event');
        return;
    }

    const e = json.data;

    document.getElementById('eventTitle').value = e.eventTitle ?? '';
    document.getElementById('eventDate').value = e.eventDate
        ? e.eventDate.substring(0, 10)
        : '';

    isEditing = true;
    currentEditId = id;

    new bootstrap.Modal(document.getElementById('addEvent')).show();
}

/* ==============================
   DELETE EVENT
============================== */
async function deleteEvent(id) {
    if (!confirm('Delete this event?')) return;

    const fd = new FormData();
    fd.append('eId', id);

    const res = await fetch('api/delete-event.php', {
        method: 'POST',
        body: fd,
        credentials: 'same-origin'
    });

    const json = await res.json();
    if (json.success) loadNews();
    else alert(json.message);
}

/* ==============================
   RESET MODAL
============================== */
document.getElementById('addEvent').addEventListener('hidden.bs.modal', () => {
    document.getElementById('eventForm').reset();
    isEditing = false;
    currentEditId = null;
});

/* ==============================
   INIT
============================== */
document.addEventListener('DOMContentLoaded', loadEvent);
</script>
