@include('layouts.Backend.head')   
@include('layouts.Backend.topnav')
@include('layouts.Backend.sidebar')
<body class="sb-nav-fixed">
            <div id="layoutSidenav_content">
                <main>
                    <div class="container-fluid px-4">
                    	<div class="main-content" id="mainContent">

					        <div class="content-section" id="dashboardContent">


					            <h1 class="mt-4">Dashboard</h1>
		                        <ol class="breadcrumb mb-4">
		                            <li class="breadcrumb-item active">Dashboard</li>
		                        </ol>

@include('layouts.Backend.dashboard_top')

		                     
		                        <div class="card mb-4">
		                            <div class="card-header">
		                                <i class="fas fa-table me-1"></i>
		                                All Posts
		                            </div>
		                            <div class="card-body">
		                                <table class="table table-bordered data-table">
                                    <thead>
                                        <tr>
                                            <th>Id</th>
                                            <th>Image</th>
                                            <th>Title</th>
                                            <th>Sub_Title</th>
                                            <th>Category</th>
                                            <th>Detail</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    </tbody>
                                </table>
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
        ajax: "{{ route('admin.dashboard') }}",
        columns: [
            {data: 'id', name: 'id'},
            {data: 'image', name: 'image'},
            {data: 'title', name: 'title'},
            {data: 'sub_title', name: 'sub_title'},
            {data: 'category', name: 'category'}, 
            {data: 'detail', name: 'detail'},
        ],
        columnDefs: [
            { targets: [1], orderable: false, searchable: false } 
        ]
    });
});
</script>

    </body>
</html>

