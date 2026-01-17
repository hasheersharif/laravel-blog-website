@include('layouts.Backend.head')   
@include('layouts.Backend.topnav')
@include('layouts.Backend.sidebar')
<body class="sb-nav-fixed">
            <div id="layoutSidenav_content">
                <main>
                    <div class="container-fluid px-4">
                    	<div class="row">
                    		<div class="col-md-12">
                    			<div class="main-content" id="mainContent">
					        <div class="content-section" id="dashboardContent">
					        <div class="content-section" id="allcatContent">
					            <h1 class="mt-4">Posts</h1>	
		                            </div>
		                        <div class="card mb-4">
		                            <div class="card-header">
		                                <div class="d-flex justify-content-end">
		                            		<div class="d-flex justify-content-end">
		                            	<!-- Add Category Modal -->
										<button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#add_new_post">
										  Add New
										</button>
		                            	</div>

										<!-- Modal -->
										<div class="modal fade" id="add_new_post" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="add_new_postLabel" aria-hidden="true">
										  <div class="modal-dialog modal-lg modal-dialog-centered">
										    <div class="modal-content">
										      <div class="modal-header">
										        <h5 class="modal-title" id="add_new_postLabel">Add Post</h5>
										        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
										      </div>
										      <div class="modal-body">
												<!-- <div class="container mt-5"> -->
												    <form method="POST" action="{{route('add_post')}}" enctype="multipart/form-data">
												    	@csrf
												        <div class="form-group">
												            <label for="title">Title:</label>
												            <input type="text" class="form-control" id="title" name="title" required>
												        </div>
												        <div class="form-group">
												            <label for="sub_title">SubTitle:</label>
												            <input type="text" class="form-control" id="sub_title" name="sub_title" required>
												        </div>
												        <div class="form-group">
												            <label for="detail">Details:</label>
												            <textarea class="form-control" id="detail" name="detail" rows="3" required></textarea>
												        </div>
												        <div class="form-group mt-2">
												            <label for="detail">Category:</label>
												            <select style="height: 30px; width: auto;" name="category">
												                @if($cats)
												                    @foreach($cats as $cat)
												                            <option>{{$cat->title}}</option>
												                    @endforeach
												                @endif
												            </select>
												        </div>

												        <div class="form-group">
												            <label for="image">Image:</label>
												            <input type="file" class="m-2" id="image" name="image" required>
												        </div>
													      <div class="modal-footer">
													        <button type="submit" class="btn btn-primary">Add Post</button>
													      </div>
												    </form>
												<!-- </div> -->
										      </div>
										    </div>
										  </div>
										</div>
		                            </div>
		                            	</div>
		                            </div>
		                            <div class="card-body" style="overflow-x: auto;">
		                                <div class="row">
		                                	<div class="col-md-12">
		                                		<table class="table table-bordered posts-data-table">
									        <thead>
									            <tr>
									                <th>Id</th>
									                <th>Image</th>
									                <th>Title</th>
									                <th>SubTitle</th>
									                <th>Detail</th>
									                <th>Category</th>
									                <th>Comments</th>
									                <th width="105px">Action</th>
									            </tr>
									        </thead>
									        <tbody>
									        </tbody>
									    </table>
		                                	</div>
		                                </div>
                                		<!-- Edit Post Modal -->
										<div class="modal fade" id="edit_post_modal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="edit_post_modal_Label" aria-hidden="true">
										    <div class="modal-dialog modal-lg modal-dialog-centered">
										        <div class="modal-content">
										            <div class="modal-header">
										                <h5 class="modal-title" id="edit_post_modal_Label">Edit Post</h5>
										                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
										            </div>
										            <div class="modal-body">
										                <form id="editPostForm" enctype="multipart/form-data">
										                    @csrf
										                    <input type="hidden" id="editPostId" name="id">
										                    <div class="form-group">
										                        <label for="editTitle">Title:</label>
										                        <input type="text" class="form-control" id="editTitle" name="title" required>
										                    </div>
										                    <div class="form-group">
										                        <label for="editSubTitle">SubTitle:</label>
										                        <input type="text" class="form-control" id="editSubTitle" name="sub_title" required>
										                    </div>
										                    <div class="form-group">
										                        <label for="editDetail">Detail:</label>
										                        <textarea class="form-control" id="editDetail" name="detail" rows="3" required></textarea>
										                    </div>
										                    <div class="form-group">
										                        <label for="editImage">Image:</label>
										                        <input type="file" class="m-2" id="editImage" name="image">
										                    </div>
										                    <div class="modal-footer">
															    <button type="button" class="btn btn-primary" onclick="updatePost()">Update Post</button>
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
       </body>
<!-- Initialize CKEditor -->
<script>
     $(document).ready(function () {
        CKEDITOR.replace('detail');
        
        // Initialize CKEditor for edit modal when it is shown
        $('#edit_post_modal').on('shown.bs.modal', function () {
            if (CKEDITOR.instances['editDetail']) {
                CKEDITOR.instances['editDetail'].destroy(true);
            }
            CKEDITOR.replace('editDetail');
        });
    });

</script>

<script type="text/javascript">
	$(document).ready(function () {
    // Initialize DataTables
    $('.posts-data-table').DataTable({
        processing: true,
        serverSide: true,
        ajax: "{{ route('admin.posts') }}",
        columns: [
            { data: 'id', name: 'id' },
            { data: 'image', name: 'image', orderable: false, searchable: false },
            { data: 'title', name: 'title' },
            { data: 'sub_title', name: 'sub_title' },
            { data: 'detail', name: 'detail' },
            { data: 'category', name: 'category' },
            { data: 'comments', name: 'comments', orderable: false, searchable: false },
            { data: 'action', name: 'action', orderable: false, searchable: false }
        ]
    });

    // Edit post
	$(document).on('click', '.edit', function () {
	    var postId = $(this).data('id');
	    $.ajax({
	        url: '/admin/posts/edit/' + postId,
	        method: 'GET',
	        success: function (data) {
	            $('#editPostId').val(data.id);
	            $('#editTitle').val(data.title);
	            $('#editSubTitle').val(data.sub_title);

	            if (CKEDITOR.instances['editDetail']) {
                    CKEDITOR.instances['editDetail'].destroy();
                }
                
                CKEDITOR.replace('editDetail');
                
                CKEDITOR.instances['editDetail'].on('instanceReady', function() {
                    this.setData(data.detail);
                });

                $('#edit_post_modal').modal('show');
            },
	        error: function (error) {
	            console.log(error);
	        }
	    });
	});




    // Delete post

    $(document).on('click', '.delete', function () {
        var postId = $(this).data('id');

        if (confirm("Are you sure you want to delete this post?")) {
            $.ajax({
                url: '/admin/posts/delete/' + postId,
                method: 'GET',
                success: function (data) {
                    $('.posts-data-table').DataTable().ajax.reload();
                    alert(data.message);
                },
                error: function (error) {
                    console.log(error);
                }
            });
        }
    });
});

    // Update post

     
function updatePost() {
        // Sync CKEditor data to the textarea
        if (CKEDITOR.instances['editDetail']) {
            CKEDITOR.instances['editDetail'].updateElement();
        }

        var formData = new FormData($('#editPostForm')[0]);

        $.ajax({
            url: "{{ route('update_post') }}",
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function (data) {
                $('#edit_post_modal').modal('hide');
                $('.posts-data-table').DataTable().ajax.reload();
                alert(data.message);
            },
            error: function (error) {
                console.log(error);
                var errorMsg = error.responseJSON ? error.responseJSON.message : 'Update failed. Check console.';
                alert(errorMsg);
            }
        });
    }
</script>

    
</html>

