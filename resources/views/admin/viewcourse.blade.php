@extends('layouts.slider')
@section('addcourse')
<div class="container-fluid">

    <h4 class="mb-4 mt-7 text-center">Available Courses</h4>

    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="card bg-white border text-dark shadow-sm h-100 card-hover">

                <img src="#"
                     class="card-img-top"
                     alt="Course Image"
                     style="width: 100%; height: 200px; object-fit: cover; border-top-left-radius: 0; border-top-right-radius: 0; display: block; margin: 0;">

                <div class="card-body">
                    <h5 class="card-title text-center fs-6">Title</h5>
                    <p class="card-text fs-6">Description</p>
                    <div class="text-center">
                        <a href="#" class="btn btn-outline-secondary btn-sm">See more</a>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection
