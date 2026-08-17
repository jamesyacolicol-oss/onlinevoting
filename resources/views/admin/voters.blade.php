@extends('layouts.admin')

@section('title', 'Voters Management')

@section('content')

    <div class="page-header">
        <div>
            <h1>Voters Management</h1>
            <p class="welcome">Manage registered voters, track voting statuses, and import records.</p>
        </div>
    </div>

    @if (!empty($message))
        <div class="alert {{ $message_type === 'error' ? 'alert-error' : 'alert-success' }}">
            <i class="fas fa-{{ $message_type === 'error' ? 'times-circle' : 'check-circle' }}"></i>
            {{ e($message) }}
        </div>
    @endif

    <!-- STATISTICS -->
    <div class="admin-stats">
        <div class="card stat-card orbit-stat-card">
            <div class="stat-icon"><i class="fas fa-users"></i></div>
            <div class="stat-value">{{ $total_voters }}</div>
            <div class="stat-label">Total Voters</div>
        </div>
        <div class="card stat-card orbit-stat-card">
            <div class="stat-icon"><i class="fas fa-clock"></i></div>
            <div class="stat-value">{{ $pending_voters }}</div>
            <div class="stat-label">Pending Status</div>
        </div>
        <div class="card stat-card orbit-stat-card">
            <div class="stat-icon"><i class="fas fa-check-double"></i></div>
            <div class="stat-value">{{ $done_voters }}</div>
            <div class="stat-label">Done / Logged In</div>
        </div>
    </div>

    <!-- IMPORT & SEARCH SECTION -->
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">

        <!-- IMPORT CARD -->
        <div class="admin-card" style="margin-bottom: 0;">
            <h3><i class="fas fa-file-arrow-up"></i> Import Voter File</h3>
            <form action="{{ route('admin.voters.import') }}" method="POST" enctype="multipart/form-data" class="search-form flex" style="margin-top: 15px;" id="importForm">
                @csrf
                <input type="file" name="import_file" id="importFile" class="form-control" accept=".csv,.xls,.xlsx,.doc,.docx,.pdf" required>
                <button type="submit" class="btn btn-search" style="background-color: #28a745;" id="importBtn">
                    <i class="fas fa-upload"></i> Upload
                </button>
            </form>
            <small style="color: #666; display: block; margin-top: 5px;">
                Accepted formats: CSV (recommended), Excel (.xls, .xlsx), Word (.doc, .docx), PDF (.pdf)
            </small>
            <small style="color: #666; display: block; margin-top: 5px;">
                Excel columns: <strong>Department, Student Number, Code</strong>
            </small>
            <small style="display: block; margin-top: 5px;">
                <a href="{{ route('admin.voters.sample') }}" class="btn btn-search" style="display: inline-flex; align-items: center; gap: 6px; margin-top: 4px; background-color: #28a745;">
                    <i class="fas fa-file-excel"></i> Download Excel Template
                </a>
            </small>
            <div style="margin-top: 15px;">
                <form method="POST" action="{{ route('admin.voters.destroyAll') }}" onsubmit="return confirm('Delete ALL voters? This cannot be undone.');">
                    @csrf
                    <button type="submit" class="btn btn-danger"
                            style="background: #ff5252; color: #fff; border: none; padding: 8px 14px; border-radius: 6px; cursor: pointer;">
                        <i class="fas fa-trash-alt"></i> Delete All Voters
                    </button>
                </form>
            </div>
        </div>

        <!-- SEARCH CARD -->
        <div class="admin-card" style="margin-bottom: 0;">
            <h3><i class="fas fa-search"></i> Search Voter</h3>
            <form method="GET" action="{{ route('admin.voters.index') }}" class="search-form flex" style="margin-top: 15px;">
                <input type="text" name="search" class="form-control"
                       placeholder="Search Student ID, Department, Code..."
                       value="{{ e($search) }}">
                <button type="submit" class="btn btn-search">
                    <i class="fas fa-search"></i> Search
                </button>
                <a href="{{ route('admin.voters.index') }}" class="btn btn-reset">
                    <i class="fas fa-rotate-left"></i> Reset
                </a>
            </form>
        </div>

    </div>

    <!-- VOTER LIST TABLE -->
    <div class="admin-card">
        <h3><i class="fas fa-list"></i> Registered Voters List</h3>

        <div class="admin-table">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Department</th>
                        <th>Student ID</th>
                        <th>Code</th>
                        <th>Status</th>
                        <th>Last Login</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($voters as $row)
                        @php
                            $isDone = in_array($row->status, ['done', 'voted']);
                            $badgeClass = $isDone ? 'green' : 'orange';
                            $statusLabel = $isDone ? 'Done' : ucfirst($row->status ?: 'pending');
                        @endphp
                        <tr>
                            <td>{{ $row->voter_id }}</td>
                            <td>{{ e($row->department ?? 'BSIT') }}</td>
                            <td>

                                @if ($isDone)

                                    <a
                                        href="{{ url('/admin/voters/detail') }}?student_id={{ urlencode($row->student_id) }}"
                                        class="student-vote-link"
                                        title="View votes of {{ $row->student_id }}"
                                    >

                                        <i class="fas fa-ballot-check"></i>

                                        {{ e($row->student_id) }}

                                    </a>

                                @else

                                    <span
                                        class="student-id-pending"
                                        title="Student must have a DONE/VOTED status before vote details are available"
                                    >

                                        {{ e($row->student_id) }}

                                    </span>

                                @endif

                            </td>
                            <td>{{ e($row->code ?? 'N/A') }}</td>
                            <td>
                                <span class="badge badge-{{ $badgeClass }}">
                                    {{ e($statusLabel) }}
                                </span>
                            </td>
                            <td>
                                @if (!empty($row->created_at))
                                    {{ e(date('M d, Y h:i A', strtotime($row->created_at))) }}
                                @else
                                    Never
                                @endif
                            </td>
                            <td>
                                <form method="POST" action="{{ route('admin.voters.destroy', $row->voter_id) }}"
                                      onsubmit="return confirm('Delete this voter?');">
                                    @csrf
                                    @method('DELETE')
                                    <input type="hidden" name="student_id" value="{{ e($row->student_id ?? '') }}">
                                    @if ($search !== '')
                                        <input type="hidden" name="search" value="{{ e($search) }}">
                                    @endif
                                    <button type="submit" class="btn btn-danger"
                                            style="background: #ff5252; color: #fff; border: none; padding: 6px 10px; border-radius: 6px; cursor: pointer;">
                                        <i class="fas fa-trash"></i> Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="empty">No voters found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

@endsection

@section('scripts')

    <!-- UPLOAD PROGRESS MODAL -->
    <div class="modal-overlay" id="uploadModal" style="display: none;">
        <div class="modal-box" style="width: 90%; max-width: 440px;">
            <div class="modal-icon modal-icon-success" id="uploadModalIcon">
                <i class="fas fa-file-arrow-up"></i>
            </div>
            <h2 class="modal-title" id="uploadModalTitle">Uploading...</h2>
            <p class="modal-text" id="uploadModalText">Please wait while your file is being uploaded.</p>

            <div class="progress" style="height: 18px; margin: 10px 0 8px;">
                <div class="progress-bar" id="uploadProgressBar" style="width: 0%;"></div>
            </div>
            <p class="modal-text" style="font-size: 1rem; font-weight: 700; color: var(--green-light);" id="uploadPercent">
                0%
            </p>

            <button type="button" class="btn btn-add" id="uploadDoneBtn" style="display: none;" onclick="window.location.reload();">
                <i class="fas fa-check"></i> Done
            </button>
        </div>
    </div>

    <style>
    .modal-overlay {
        position: fixed;
        top: 0; left: 0; right: 0; bottom: 0;
        background: rgba(0, 0, 0, 0.65);
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 9999;
    }
    .modal-box {
        background: #1e2330;
        border: 1px solid #2c3345;
        border-radius: 14px;
        padding: 30px 35px;
        text-align: center;
        box-shadow: 0 12px 45px rgba(0, 0, 0, 0.6);
    }
    .modal-icon-success {
        width: 70px;
        height: 70px;
        margin: 0 auto 15px;
        border-radius: 50%;
        background: rgba(40, 167, 69, 0.15);
        color: #2ecc71;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 34px;
    }
    .modal-title {
        color: #fdfbf5;
        margin: 0 0 8px;
        font-size: 22px;
    }
    .modal-text {
        color: #b8c0d0;
        margin: 0 0 10px;
        font-size: 14px;
    }
    </style>

    <script>
    document.addEventListener("DOMContentLoaded", function () {
        var form = document.getElementById("importForm");
        var fileInput = document.getElementById("importFile");
        var uploadBtn = document.getElementById("importBtn");

        if (!form) return;

        form.addEventListener("submit", function (e) {
            var file = fileInput.files[0];
            if (!file) {
                alert("Please select a file to upload.");
                e.preventDefault();
                return;
            }

            e.preventDefault();

            var modal = document.getElementById("uploadModal");
            var bar = document.getElementById("uploadProgressBar");
            var percentLabel = document.getElementById("uploadPercent");
            var modalTitle = document.getElementById("uploadModalTitle");
            var modalText = document.getElementById("uploadModalText");
            var doneBtn = document.getElementById("uploadDoneBtn");
            var icon = document.getElementById("uploadModalIcon");

            modal.style.display = "flex";
            bar.style.width = "0%";
            percentLabel.textContent = "0%";
            modalTitle.textContent = "Uploading...";
            modalText.textContent = "Please wait while your file is being uploaded.";
            doneBtn.style.display = "none";
            icon.innerHTML = '<i class="fas fa-file-arrow-up"></i>';
            icon.style.color = "#2ecc71";
            uploadBtn.disabled = true;

            var fd = new FormData(form);

            var xhr = new XMLHttpRequest();

            xhr.upload.addEventListener("progress", function (evt) {
                if (evt.lengthComputable) {
                    var pct = Math.round((evt.loaded / evt.total) * 100);
                    bar.style.width = pct + "%";
                    percentLabel.textContent = pct + "%";
                }
            });

            xhr.addEventListener("load", function () {
                if (xhr.status >= 200 && xhr.status < 300) {
                    bar.style.width = "100%";
                    percentLabel.textContent = "100%";

                    var serverMsg = "";
                    try {
                        var doc = new DOMParser().parseFromString(xhr.responseText, "text/html");
                        var alertBox = doc.querySelector(".alert");
                        if (alertBox) {
                            serverMsg = alertBox.textContent.trim().replace(/\s+/g, " ");
                        }
                    } catch (err) { /* ignore */ }

                    var isSuccess = serverMsg.indexOf("added") !== -1 && serverMsg.indexOf("0 voter(s) added") === -1;

                    if (isSuccess) {
                        modalTitle.textContent = "Import Complete!";
                        modalText.textContent = serverMsg || "Your file has been uploaded successfully. Refreshing...";
                        icon.innerHTML = '<i class="fas fa-check-circle"></i>';
                        icon.style.color = "#2ecc71";
                    } else {
                        modalTitle.textContent = "Import Notice";
                        modalText.textContent = serverMsg || "No new voters were imported. Please check the file format.";
                        icon.innerHTML = '<i class="fas fa-exclamation-triangle"></i>';
                        icon.style.color = "#ffc107";
                    }

                    doneBtn.style.display = "inline-flex";
                    setTimeout(function () {
                        window.location.reload();
                    }, 2500);
                } else {
                    modalTitle.textContent = "Upload Failed";
                    modalText.textContent = "Something went wrong. Please try again.";
                    icon.innerHTML = '<i class="fas fa-times-circle"></i>';
                    icon.style.color = "#ff5252";
                    doneBtn.style.display = "inline-flex";
                    doneBtn.innerHTML = '<i class="fas fa-times"></i> Close';
                    doneBtn.onclick = function () { modal.style.display = "none"; uploadBtn.disabled = false; };
                }
            });

            xhr.addEventListener("error", function () {
                modalTitle.textContent = "Upload Failed";
                modalText.textContent = "A network error occurred. Please try again.";
                icon.innerHTML = '<i class="fas fa-times-circle"></i>';
                icon.style.color = "#ff5252";
                doneBtn.style.display = "inline-flex";
                doneBtn.innerHTML = '<i class="fas fa-times"></i> Close';
                doneBtn.onclick = function () { modal.style.display = "none"; uploadBtn.disabled = false; };
            });

            xhr.open("POST", form.action);
            xhr.send(fd);
        });
    });
    </script>

{{-- BEGIN CLICKABLE VOTER STUDENT ID --}}

<style>

.student-vote-link {

    display:inline-flex;

    align-items:center;

    gap:7px;

    color:var(--green-light, #2ecc71);

    font-weight:800;

    text-decoration:none;

    padding:6px 10px;

    border-radius:8px;

    background:rgba(0,168,79,.10);

    border:1px solid rgba(0,168,79,.20);

    transition:
        all .15s ease;

}

.student-vote-link:hover {

    color:#fff;

    background:var(--green, #00a84f);

    transform:translateY(-1px);

    box-shadow:
        0 5px 15px rgba(0,168,79,.25);

}

.student-id-pending {

    font-weight:700;

    opacity:.85;

}

.view-votes-button {

    display:inline-flex;

    align-items:center;

    justify-content:center;

    gap:6px;

    margin-left:6px;

    padding:6px 10px;

    border-radius:8px;

    background:#00a84f;

    color:#fff;

    text-decoration:none;

    font-size:.82rem;

    font-weight:700;

}

.view-votes-button:hover {

    background:#008f45;

    color:#fff;

}

</style>

{{-- END CLICKABLE VOTER STUDENT ID --}}

@endsection
