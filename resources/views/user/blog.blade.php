@extends('user.master')
@section('content')

<section class="py-5 text-white" style="background: var(--main-gradient);">
    <div class="container text-center">
        <h1 class="display-4 mb-3 slider-h1">Latest Veterinary Tips & Pet Care Blogs</h1>
        <p class="lead mb-4">Explore expert articles, pet health guides, and vet advice to keep your furry friends happy and healthy.</p>
        <a href="#blogPosts" class="btn btn-warning btn-lg mt-3">Read Blogs</a>
    </div>
</section>

<section class="ftco-section bg-light" id="blogPosts">
  <div class="container">
    <div class="row d-flex">

      @foreach ($blogs as $blog)
        <div class="col-md-4 d-flex ftco-animate">
          <div class="blog-entry align-self-stretch">

            {{-- blog image --}}
            <a href="{{ route('blogs.show', $blog->id) }}" 
               class="block-20 rounded" 
               style="background-image: url('{{ asset('storage/' . $blog->image) }}');">
            </a>

            <div class="text p-4">
              <div class="meta mb-2">
                <div><a href="#">{{ $blog->created_at->format('F d, Y') }}</a></div>
                <div><a href="#">{{ $blog->author }}</a></div>
                <div><a href="#" class="meta-chat"><span class="fa fa-comment"></span> 0</a></div>
              </div>
              <h3 class="heading">
                <a href="{{ route('blogs.show', $blog->id) }}">{{ $blog->title }}</a>
              </h3>
            </div>

          </div>
        </div>
      @endforeach

    </div>

    {{-- Pagination --}}
    <div class="row mt-5">
      <div class="col text-center">
        {{ $blogs->links() }}
      </div>
    </div>

  </div>
</section>

@endsection
