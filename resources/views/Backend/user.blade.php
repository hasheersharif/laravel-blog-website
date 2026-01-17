@include('layouts.Backend.head')
@include('layouts.Backend.topnav')
@include('layouts.Backend.sidebar')
<body class="sb-nav-fixed">
    <div id="layoutSidenav_content">
        <main>
            <div class="container-fluid px-4">
                <div class="main-content" id="mainContent">
                    <div class="content-section" id="dashboardContent">
                        <div class="content-section" id="allcatContent">
                            <h1 class="mt-4">Users</h1>
                            <div class="card mb-4">
                                <div class="card-header">
                                    <i class="fas fa-table me-1"></i>
                                    All Users
                                </div>
                                <div class="card-body">
                                    <table class="table table-bordered data-table">
                                        <thead>
                                            <tr>
                                                <th>Id</th>
                                                <th>Name</th>
                                                <th>Email</th>
                                                <th>Role</th>
                                                <th>Created_at</th>
                                                <th>Updated_at</th>
                                                <th width="105px">Operations</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                        </tbody>
                                    </table>

                                    <div class="modal fade" id="edit_user_modal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="edit_user_modal_Label" aria-hidden="true">
                                        <div class="modal-dialog modal-lg modal-dialog-centered">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="edit_user_modal_Label">Edit User</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <form id="editCategoryForm" enctype="multipart/form-data">
                                                        @csrf
                                                        <input type="hidden" id="editUserId" name="id">
                                                        <div class="form-group mt-3">
                                                            <label for="editName">Name:</label>
                                                            <input type="text" class="form-control" id="editName" name="name" required>
                                                        </div>
                                                        <div class="form-group mt-3">
                                                            <label for="editEmail">Email:</label>
                                                            <input type="email" class="form-control" id="editEmail" name="email" required>
                                                        </div>
                                                        <div class="form-group mt-3">
                                                            <label for="role">Role:</label>
                                                            <select class="mb-5" style="width: 10%; border-color: green; border-radius: 4px;" name="role" id="role">
                                                                <option value="0">User</option>
                                                                <option value="1">Admin</option>
                                                            </select>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-primary" onclick="updateUser()">Update User</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>  
                            </div>
                        </div>        
                    </div>
                </main>
@include('layouts.Backend.footer')
            </div>
        </div>

<script>
    $(function () {
        var table = $('.data-table').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ route('admin.users') }}",
            columns: [
                {data: 'id', name: 'id'},
                {data: 'name', name: 'name'},
                {data: 'email', name: 'email'},
                {
                    data: 'is_admin',
                    name: 'is_admin',
                    render: function (data, type, row) {
                        return data ? 'Admin' : 'User';
                    }
                },
                {
                    data: 'created_at',
                    name: 'created_at',
                    render: function (data, type, row) {
                        return moment(data).format('YYYY-MM-DD HH:mm:ss');
                    }
                },
                {
                    data: 'updated_at',
                    name: 'updated_at',
                    render: function (data, type, row) {
                        return moment(data).format('YYYY-MM-DD HH:mm:ss');
                    }
                },
                {data: 'action', name: 'action', orderable: false, searchable: false},
            ]
        });

        // Edit button functionality
        $('body').on('click', '.edit-btn', function () {
            var userId = $(this).data('id');
            $.ajax({
                url: '/admin/users/edit/' + userId,
                method: 'GET',
                success: function (data) {
                    $('#editUserId').val(data.id);
                    $('#editName').val(data.name);
                    $('#editEmail').val(data.email);
                    $('#role').val(data.is_admin ? '1' : '0');
                    $('#edit_user_modal').modal('show');
                },
                error: function (error) {
                    console.log(error);
                }
            });
        });

        // Delete button functionality
        $('body').on('click', '.delete-btn', function () {
            var userId = $(this).data('id');
            if (confirm("Are you sure want to delete this user?")) {
                $.ajax({
                    url: '/admin/users/delete/' + userId,
                    method: 'GET',
                    success: function (data) {
                        table.ajax.reload();
                    },
                    error: function (error) {
                        console.log(error);
                    }
                });
            }
        });
    });

    function updateUser() {
        var formData = new FormData($('#editCategoryForm')[0]);
        $.ajax({
            url: '/admin/users/update',
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function (data) {
                $('#edit_user_modal').modal('hide');
                $('.data-table').DataTable().ajax.reload();
            },
            error: function (error) {
                console.log(error);
            }
        });
    }
</script>

</body>
</html>
