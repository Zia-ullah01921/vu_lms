@extends('layouts.main')
@section('content')

<form action="{{route('lecturesave')}}" method="post">
    @csrf

    <div class="container mt-5">
        <div class="card shadow rounded-4 border-0">
            <div class="card-body p-4">
                <h4 class="text-center mb-4 text-primary">Add YouTube Videos</h4>

                {{-- Row with 2 Inputs and 2 Buttons --}}
                <div class="row g-2 mb-3">
                    <div class="col-md-5">
                        <label for="">Title</label>
                        <input type="text" name="title" id="videoTitle" class="form-control" placeholder="Video Title">
                    </div>
                    <div class="col-md-5">
                        <label for="">URL</label>
                        <input type="text" name="url" id="videoURL" class="form-control" placeholder="YouTube URL">
                    </div>
                    <div class="col-md-2 d-grid">
                        <button type="submit" class="btn btn-success ">Add</button>
                    </div>
                </div>

                {{-- Video Preview List --}}
                <ul id="videoList" class="list-group mb-3"></ul>
            </div>
        </div>
    </div>
</form>
<div class="container mt-4">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    Uploaded Lectures
                </div>
                <div class="card-body">
                    <table class="table table-bordered table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th>Title</th>
                                <th>URL</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($lectureups as $lectureup)
                                <tr>
                                    <td>{{ $lectureup->title }}</td>
                                    <td>
                                        <a href="{{ $lectureup->url }}" target="_blank">{{ $lectureup->url }}</a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection