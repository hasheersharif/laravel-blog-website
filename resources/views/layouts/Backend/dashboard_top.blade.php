	<div class="row">
									<div class="col-xl-3 col-md-6">
		                                <div class="card bg-success text-white mb-4">
		                                    <div class="card-body">Total Users <br> <h4>{{$totalusers}}</h4></div>
		                                    <div class="card-footer d-flex align-items-center justify-content-between">
		                                        <a class="small text-white stretched-link" style="cursor: pointer;" onclick="showContent('views')" href="{{route('admin.users')}}">View Details</a>
		                                        <div class="small text-white"><i class="fas fa-angle-right"></i></div>
		                                    </div>
		                                </div>
		                            </div>
									<div class="col-xl-3 col-md-6">
		                                <div class="card bg-danger text-white mb-4">
		                                    <div class="card-body">Total Admins <br> <h4>{{$totaladmins}}</h4></div>
		                                    <div class="card-footer d-flex align-items-center justify-content-between">
		                                        <a class="small text-white stretched-link" style="cursor: pointer;" onclick="showContent('views')" href="{{route('admin.users')}}">View Details</a>
		                                        <div class="small text-white"><i class="fas fa-angle-right"></i></div>
		                                    </div>
		                                </div>
		                            </div>
		                            <div class="col-xl-3 col-md-6">
		                                <div class="card bg-primary text-white mb-4">
		                                    <div class="card-body">Total Categories <br> <h4>{{$totalcats}}</h4></div>
		                                    <div class="card-footer d-flex align-items-center justify-content-between">
		                                        <a class="small text-white stretched-link" style="cursor: pointer;" href="{{route('admin.categories')}}">View Details</a>
		                                        <div class="small text-white"><i class="fas fa-angle-right"></i></div>
		                                    </div>
		                                </div>
		                            </div>
		                            <div class="col-xl-3 col-md-6">
		                                <div class="card bg-warning text-white mb-4">
		                                    <div class="card-body">Total Posts <br> <h4>{{$totalposts}}</h4></div>
		                                    <div class="card-footer d-flex align-items-center justify-content-between">
		                                        <a class="small text-white stretched-link" style="cursor: pointer;" href="{{route('admin.posts')}}">View Details</a>
		                                        <div class="small text-white"><i class="fas fa-angle-right"></i></div>
		                                    </div>
		                                </div>
		                            </div>
		                            