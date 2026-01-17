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
                            <h1 class="mt-4">Comments</h1>
                            <div class="card mb-4">
                                <div class="card-header">
                                    <i class="fas fa-table me-1"></i>
                                    All Comments
                                </div>
                                <div class="card-body">
                                    <table class="table table-bordered posts-data-table">
                                        <thead>
                                            <tr>
                                                <th>Id</th>
                                                <th>Post_Id</th>
                                                <th>User_Name</th>
                                                <th>Comment</th>
                                                <th width="105px">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody></tbody>
                                    </table>
                                    <!-- Edit Comment Modal -->
                                    <!-- Edit Comment Modal -->
                                    <div class="modal fade" id="edit_com_modal" tabindex="-1" aria-labelledby="edit_com_modal_Label" aria-hidden="true">
                                        <div class="modal-dialog modal-lg modal-dialog-centered">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="edit_com_modal_Label">Edit Comment</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <form id="editCommentForm" enctype="multipart/form-data" action="{{ route('update_comment') }}">
                                                        @csrf
                                                        <input type="hidden" id="editCommentId" name="id">
                                                        <div class="form-group">
                                                            <label for="edit_comment">Edit Comment:</label>
                                                            <textarea class="form-control" id="edit_comment" name="comment" rows="3"></textarea>
                                                        </div>
                                                        <div class="form-check mt-3 mb-3">
                                                            <input class="form-check-input" type="checkbox" id="edit_is_aproved" name="is_approved">
                                                            <label class="form-check-label" for="edit_is_aproved">Approve</label>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-primary" onclick="updateComment()">Update Comment</button>
                                                        </div>
                                                    </form>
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
          $(document).ready(function () {
    var postId = "{{ $postId }}";

    // Initialize DataTables with event delegation
    var table = $('.posts-data-table').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: "/admin/comments/" + postId,
            type: 'GET'
        },
        columns: [
            { data: 'id', name: 'id' },
            { data: 'post_id', name: 'post_id', orderable: false, searchable: false },
            { data: 'user_name', name: 'user_name' },
            { data: 'comment', name: 'comment' },
            { data: 'action', name: 'action', orderable: false, searchable: false },
        ]
    });

    // Use event delegation for 'edit' button clicks
    $('.posts-data-table').on('click', '.edit', function () {
        var commentId = $(this).closest('tr').find('td:first').text();
        $.ajax({
            url: '/admin/comments/edit/' + commentId,
            method: 'GET',
            success: function (data) {
                $('#editCommentId').val(data.id);
                $('#edit_comment').val(data.comment);
                $('#edit_is_aproved').prop('checked', data.is_approved); // Assuming 'is_approved' is a boolean field
                $('#edit_com_modal').modal('show'); // Ensure modal ID matches here
            },
            error: function (error) {
                console.log(error);
            }
        });
    });


    function updateComment() {
    var commentId = $('#editCommentId').val();
    $.ajax({
        url: "{{ route('update_comment') }}",
        method: 'POST',
        data: $('#editCommentForm').serialize(),
        success: function (response) {
            // Refresh DataTable on success
            $('.posts-data-table').DataTable().ajax.reload();
            $('#edit_com_modal').modal('hide');
        },
        error: function (error) {
            console.log(error);
            // Handle error scenario
        }
    });
}
});

        </script>
    </body>
</html>
