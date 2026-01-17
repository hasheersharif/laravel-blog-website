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
                        <h1 class="mt-4">Categories</h1>
                        <div class="card mb-4">
                            <div class="card-header">
                                <div class="d-flex justify-content-end">
                                    <!-- Add Category Modal -->
                                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#add_cat_modal">
                                      Add New
                                    </button>
                                </div>

                                <!-- Modal -->
                                <div class="modal fade" id="add_cat_modal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                                  <div class="modal-dialog modal-lg modal-dialog-centered">
                                    <div class="modal-content">
                                      <div class="modal-header">
                                        <h5 class="modal-title" id="staticBackdropLabel">Add Category</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                      </div>
                                      <div class="modal-body">
                                        <form method="POST" action="{{route('new_category')}}" enctype="multipart/form-data">
                                            @csrf
                                            <div class="form-group">
                                                <label for="title">Title:</label>
                                                <input type="text" class="form-control" id="title" name="title" required>
                                            </div>
                                            <div class="form-group">
                                                <label for="detail">Details:</label>
                                                <textarea class="form-control" id="detail" name="detail" rows="3" required></textarea>
                                            </div>
                                            <div class="form-group">
                                                <label for="image">Image:</label>
                                                <input type="file" class="m-2" id="image" name="image" required>
                                            </div>
                                              <div class="modal-footer">
                                                <button type="submit" class="btn btn-primary">Add Category</button>
                                              </div>
                                        </form>
                                      </div>
                                    </div>
                                  </div>
                                </div>
                            </div>
                            <div class="card-body">
                                <table class="table table-bordered data-table">
                                    <thead>
                                        <tr>
                                            <th>Id</th>
                                            <th>Title</th>
                                            <th>Detail</th>
                                            <th>Image</th>
                                            <th width="105px">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    </tbody>
                                </table>

                                <!-- Category Edit Modal -->
                                <div class="modal fade" id="edit_cat_modal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="edit_cat_modal_Label" aria-hidden="true">
								    <div class="modal-dialog modal-lg modal-dialog-centered">
								        <div class="modal-content">
								            <div class="modal-header">
								                <h5 class="modal-title" id="edit_cat_modal_Label">Edit Category</h5>
								                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
								            </div>
								            <div class="modal-body">
								                <form id="editCategoryForm" enctype="multipart/form-data">
								                    @csrf
								                    <input type="hidden" id="editCategoryId" name="id">
								                    <div class="form-group">
								                        <label for="editTitle">Title:</label>
								                        <input type="text" class="form-control" id="editTitle" name="title" required>
								                    </div>
								                    <div class="form-group">
								                        <label for="editDetail">Details:</label>
								                        <textarea class="form-control" id="editDetail" name="detail" rows="3" required></textarea>
								                    </div>
								                    <div class="form-group">
								                        <label for="editImage">Image:</label>
								                        <input type="file" class="m-2" id="editImage" name="image">
								                    </div>
								                    <div class="modal-footer">
								                        <button type="button" class="btn btn-primary" onclick="updateCategory()">Update Category</button>
								                    </div>
								                </form>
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

    <script type="text/javascript">
      $(function () {
        var table = $('.data-table').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ route('admin.categories') }}",
            columns: [
                {data: 'id', name: 'id'},
                {data: 'title', name: 'title'},
                {data: 'detail', name: 'detail'},
                {data: 'image', name: 'image'},
                {data: 'action', name: 'action', orderable: false, searchable: false},
            ]
        });

        // Edit Category
        $(document).on('click', '.edit', function () {
		    var categoryId = $(this).data('id');
		    $.ajax({
		        url: '/admin/categories/edit/' + categoryId,
		        method: 'GET',
		        success: function (data) {
		            $('#editCategoryId').val(data.id);
		            $('#editTitle').val(data.title);
		            $('#editDetail').val(data.detail);
		            $('#edit_cat_modal').modal('show');
		        },
		        error: function (error) {
		            console.log(error);
		        }
		    });
		});

        // Delete Category
        $('.data-table').on('click', '.delete', function () {
            var categoryId = $(this).data('id');

            if (confirm("Are you sure you want to delete this category?")) {
                $.ajax({
                    url: '/admin/categories/delete/' + categoryId,
                    method: 'GET',
                    success: function (data) {
                        table.ajax.reload();
                        alert(data.message);
                    },
                    error: function (error) {
                        console.log(error);
                    }
                });
            }
        });
      });


      function updateCategory() {
		    var formData = new FormData($('#editCategoryForm')[0]);
		    $.ajax({
		        url: '/admin/categories/update',
		        method: 'POST',
		        data: formData,
		        processData: false,
		        contentType: false,
		        success: function (data) {
		            // Handle success
		            $('#edit_cat_modal').modal('hide');
		            // Reload the DataTable to reflect the changes
		            $('.data-table').DataTable().ajax.reload();
		            alert(data.message);
		        },
		        error: function (error) {
		            console.log(error);
		        }
		    });
		}
    </script>
</body>
</html>
