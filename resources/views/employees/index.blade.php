<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Employee Management</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />

    <!-- DataTables CSS -->
    <link href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css" rel="stylesheet" />

    <style>
        img.rounded-circle {
            object-fit: cover;
            width: 40px;
            height: 40px;
        }
    </style>
</head>
<body class="p-4">

<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Employee Management</h2>
        <button class="btn btn-primary" id="addEmployeeBtn">Add Employee</button>
    </div>

    <table id="employeeTable" class="display table table-bordered" style="width:100%">
        <thead>
        <tr>
            <th>#</th>
            <th>Avatar</th>
            <th>Name</th>
            <th>Email</th>
            <th>Mobile</th>
            <th>Department</th>
            <th>Designation</th>
            <th>Action</th>
        </tr>
        </thead>
    </table>
</div>

<!-- Employee Modal -->
<div class="modal fade" id="employeeModal" tabindex="-1" aria-labelledby="employeeModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form id="employeeForm" enctype="multipart/form-data">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="employeeModalLabel">Add Employee</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">
                    <input type="hidden" id="id" name="id" />

                    <div class="mb-3">
                        <label for="full_name" class="form-label">Full Name</label>
                        <input type="text" id="full_name" name="full_name" class="form-control" required />
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" id="email" name="email" class="form-control" required />
                    </div>

                    <div class="mb-3">
                        <label for="mobile" class="form-label">Mobile</label>
                        <input type="text" id="mobile" name="mobile" class="form-control" required />
                    </div>

                    <div class="mb-3">
                        <label for="department" class="form-label">Department</label>
                        <input type="text" id="department" name="department" class="form-control" required />
                    </div>

                    <div class="mb-3">
                        <label for="designation" class="form-label">Designation</label>
                        <input type="text" id="designation" name="designation" class="form-control" required />
                    </div>

                    <div class="mb-3">
                        <label for="avatar" class="form-label">Avatar</label>
                        <input type="file" id="avatar" name="avatar" class="form-control" accept="image/*" />
                        <div class="mt-2">
                            <img id="avatarPreview" src="" alt="Avatar Preview" class="rounded-circle d-none" />
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary" id="saveBtn">Save</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- Bootstrap JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<!-- DataTables JS -->
<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>

<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
$(document).ready(function () {
    $.ajaxSetup({
        headers: { "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content") },
    });

    let employeeModal = new bootstrap.Modal(document.getElementById("employeeModal"));

    let table = $("#employeeTable").DataTable({
        processing: true,
        serverSide: true,
        ajax: "{{ route('employees.list') }}",
        columns: [
            { data: "DT_RowIndex", name: "DT_RowIndex" },
            { data: "avatar", name: "avatar", orderable: false, searchable: false },
            { data: "full_name", name: "full_name" },
            { data: "email", name: "email" },
            { data: "mobile", name: "mobile" },
            { data: "department", name: "department" },
            { data: "designation", name: "designation" },
            { data: "action", name: "action", orderable: false, searchable: false },
        ],
    });

    // Show Add Modal
    $("#addEmployeeBtn").click(function () {
        $("#employeeForm")[0].reset();
        $("#id").val("");
        $("#avatarPreview").attr("src", "").addClass("d-none");
        $("#employeeModalLabel").text("Add Employee");
        employeeModal.show();
    });

    // Avatar Preview
    $("#avatar").change(function () {
        const file = this.files[0];
        if (file) {
            let reader = new FileReader();
            reader.onload = function (e) {
                $("#avatarPreview").attr("src", e.target.result).removeClass("d-none");
            };
            reader.readAsDataURL(file);
        } else {
            $("#avatarPreview").attr("src", "").addClass("d-none");
        }
    });

    // Submit Form (Add/Edit)
    $("#employeeForm").submit(function (e) {
        e.preventDefault();

        let id = $("#id").val();
        let url = id ? `/employees/${id}` : "/employees";
        let method = "POST"; // We'll use method override for PUT

        let formData = new FormData(this);

        if (id) {
            formData.append("_method", "PUT");
        }

        $("#saveBtn").prop("disabled", true);

        $.ajax({
            url: url,
            type: method,
            data: formData,
            contentType: false,
            processData: false,
            success: function (res) {
                Swal.fire("Success!", res.message, "success");
                employeeModal.hide();
                table.ajax.reload(null, false);
            },
            error: function (xhr) {
                let errors = xhr.responseJSON?.errors;
                let msg = "";
                if (errors) {
                    for (const key in errors) {
                        if (errors.hasOwnProperty(key)) {
                            msg += errors[key][0] + "<br>";
                        }
                    }
                } else {
                    msg = "Something went wrong!";
                }
                Swal.fire("Error", msg, "error");
            },
            complete: function () {
                $("#saveBtn").prop("disabled", false);
            },
        });
    });

}); // doc ready

// Edit employee function (global)
function editEmployee(id) {
    $.get(`/employees/${id}`, function (employee) {
        $("#id").val(employee.id);
        $("#full_name").val(employee.full_name);
        $("#email").val(employee.email);
        $("#mobile").val(employee.mobile);
        $("#department").val(employee.department);
        $("#designation").val(employee.designation);

        if (employee.avatar) {
            $("#avatarPreview").attr("src", `{{ asset('uploads/avatars') }}/${employee.avatar}`).removeClass("d-none");
        } else {
            $("#avatarPreview").attr("src", "").addClass("d-none");
        }

        $("#employeeModalLabel").text("Edit Employee");
        let modal = bootstrap.Modal.getOrCreateInstance(document.getElementById("employeeModal"));
        modal.show();
    });
}

// Delete employee function (global)
function deleteEmployee(id) {
    Swal.fire({
        title: "Are you sure?",
        text: "This action cannot be undone.",
        icon: "warning",
        showCancelButton: true,
        confirmButtonText: "Yes, delete it",
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: `/employees/${id}`,
                type: "DELETE",
                headers: { "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content") },
                success: function () {
                     window.location.href = '/employees';
                    $("#employeeTable").DataTable().ajax.reload(null, false);
                    Swal.fire("Deleted!", "Employee has been deleted.", "success");
                },
                error: function () {
                    Swal.fire("Error", "Could not delete employee.", "error");
                },
            });
        }
    });
}
</script>

</body>
</html>
