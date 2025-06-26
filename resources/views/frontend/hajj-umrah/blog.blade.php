@extends($location . '.layouts.app')

@section('title')
    Blog
@endsection


@section('content')
    <main class="overflow-hidden">
        <!-- home_area -->
        <div class="inner_home" style="background-image: url({{ asset(getSettingsData('140', 'image')) }});">
            <div class="container">
                @if(isset($category))
                    <h1> Blogs of {{ $category->name }}</h1>
                @else
                    <h1>{{ getSettingsData('140', 'title') }}</h1>
                @endif
            </div>
        </div>
        <!-- pupular_blog_page -->
         <div class="popular_blog_page">
            <div class="container">
                <div class="travel_top text-center">
                    <div>
                        <h2>Know What To Do And Ger Inspired For Nest Trip</h2>
                        <p>Know whal to do and ger inspired for nest trip</p>
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-9 mt_50">
                        @foreach ($blogs as $blog)
                            <div class="item">
                                <div class="brand_area" style="background-image: url({{ $blog->image ? asset($blog->image) : asset($locationURL . '/img/blog.jpg') }});"></div>
                                <div class="brand_content text-center">
                                    <div class="categorie_box">{{ $blog->category->name }}</div>
                                    <div class="book_top_date">
                                        <h3><i class="fas fa-user"></i>{{ $blog->createdBy->contactBook->first_name }}
                                        {{ $blog->createdBy->contactBook->last_name }}</h3>
                                        <span><i class="far fa-calendar-alt"></i>{{ date('F d, Y', strtotime($blog->created_at)) }}</span>
                                    </div>
                                    <h2>{{ $blog->title }}</h2>
                                    <p>{!! Str::limit($blog->description, 150, '...') !!}</p>
                                    <a href="{{ route('blog.details', ['id'=>$blog->id]) }}" class="hotel_btn">Details</a>
                                </div>
                            </div>
                        @endforeach
                        
                        <div class="wrap-pagination">
                            {{ $blogs->links() }}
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
                        </div>
                    </div>
                </div>
            </div>
         </div>
    </main>
@endsection

