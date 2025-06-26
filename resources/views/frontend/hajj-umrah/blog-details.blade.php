@extends($location . '.layouts.app')

@section('title')
    Blog
@endsection


@section('content')
    <main class="overflow-hidden">
        <!-- home_area -->
       <div class="inner_home" style="background-image: url({{ asset($locationURL . '/img/home_bg-2.jpg')}});">
           <div class="container">
               <h1>{{ $blog->title }}</h1>
           </div>
       </div>
       <!-- single_blog_details -->
        <div class="single_blog_details">
            <div class="container">
                <div class="row">
                    <div class="col-lg-9 mt_50">
                        <div class="single_blog_cont">
                            <div class="single_blog_image">
                                <img src="{{ $blog->image ? asset($blog->image) : asset($locationURL . '/img/blog.jpg') }}" alt="" class="w-100">
                            </div>
                            <h2>{{ $blog->title }}</h2>
                            <div class="book_top_date">
                                <h3><i class="fas fa-user"></i>{{ $blog->createdBy->contactBook->first_name }}
                                        {{ $blog->createdBy->contactBook->last_name }}</h3>
                                <a href="#"><i class="far fa-calendar-alt"></i>{{ date('F d, Y', strtotime($blog->created_at)) }}</a>
                            </div>
                            {!! $blog->description !!}
                        </div>
                    </div>
                    <div class="col-lg-3 mt_50">
                        <div class="right_popular_side">
                            <h2>Blog Categories</h2>
                            <ul>
                                <li><a href="{{ route('blog.list') }}">All</a> <span>{{ $totalBlogs }}</span></li>
                                @foreach ($blogCategories as $category)
                                    <li><a href="{{ route('category.wise.blog', ['category_id'=>$category->id]) }}">{{ $category->name }}</a> <span>{{ $category->blogs_count }}</span></li>
                                @endforeach
                            </ul>
                            <h2>Latest Blog</h2>
                            @foreach ($latestBlogs as $blog)
                                <div class="latest_cart_blog">
                                    <img src="{{ $blog->image ? asset($blog->image) : asset($locationURL . '/img/blog.jpg') }}" alt="">
                                    <div class="latest_cart_blog_cont">
                                        <h3>{{ $blog->title }}</h3>
                                        <p>{{ date('M d, y', strtotime($blog->created_at)) }}</p>
                                        <a href="{{ route('blog.details', ['id'=>$blog->id]) }}">Read More</a>
                                    </div>
                                </div>
                            @endforeach
                            

                            <h2>Latest Umrah packages</h2>

                            @foreach ($latestPackages as $package)
                                <div class="latest_cart_blog">
                                    <img src="{{ $package->image ? asset($package->image) : asset($locationURL . '/img/def_package.jpg') }}" alt="">
                                    <div class="latest_cart_blog_cont">
                                        <h3>{{ $package->name }}</h3>
                                        <p>{{ date('M d, y', strtotime($package->created_at)) }}</p>
                                        <a href="{{ route('package.details', ['id'=>$package->id]) }}">Read More</a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

@endsection
