public function posts()
    {
        $cats = Category::all();
        $posts = Post::all();
        
        return view('Backend.posts' , ['posts' => $posts , 'cats' => $cats]);
    }
















    <table id="addcatdatatables">
                                            <thead>
                                                <tr>
                                                    <th>#</th>
                                                    <th>Image</th>
                                                    <th>Title</th>
                                                    <th>SubTitle</th>
                                                    <th>Detail</th>
                                                    <th>Category</th>
                                                    <th>Comments</th>
                                                    <!-- <th>Status</th> -->
                                                    <th>Operations</th>
                                                </tr>
                                            </thead>
                                            <tfoot>
                                                <tr>
                                                    <th>#</th>
                                                    <th>Image</th>
                                                    <th>Title</th>
                                                    <th>SubTitle</th>
                                                    <th>Detail</th>
                                                    <th>Category</th>
                                                    <th>Comments</th>
                                                    <!-- <th>Status</th> -->
                                                    <th>Operations</th>
                                                </tr>
                                            </tfoot>
                                            <tbody>
                                                
                                                    <a href="facebook.com">
                                                    @foreach($posts as $post)
                                                    <tr>
                                                        <td>{{$post->id}}</td>
                                                        <td><img style="width: 50px; hight: 50px; border-radius: 6px;" src="{{ asset('uploads/posts/' . $post->image) }}"></td>
                                                        <td>{{$post->title}}</td>
                                                        <td>{{$post->sub_title}}</td>
                                                        <td>{{$post->detail}}</td>
                                                        <td>{{$post->category}}</td>
                                                        <td>
                                                            <a href="/admin/comments/{{$post->id}}" class="btn btn-primary px-3 py-1">Comments</a>
                                                        </td>
                                                        <td>
                                                            <button type="button" style="color: white;" class="btn btn-warning edit-btn" data-id="{{$post->id}}" data-bs-toggle="modal" data-bs-target="#edit_post_modal">
                                                                <i class="far fa-edit" style="color: white;"></i>
                                                            </button>
                                                            <a href="/admin/posts/delete/{{$post->slug}}" class="btn btn-danger px-3 py-1"><i class="far fa-trash-alt" style="color: white;"></i></a>
                                                        </td>
                                                    </tr>
                                                @endforeach     
                                                    </a>
                                            </tbody>
                                        </table>