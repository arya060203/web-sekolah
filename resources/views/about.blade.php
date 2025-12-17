@extends('layouts.admin')

@section('main-content')
    <!-- Page Heading -->
    <h1 class="h3 mb-4 text-gray-800">{{ __('About') }}</h1>

    <div class="row justify-content-center">

        <div class="col-lg-10">

            <div class="card shadow mb-4">

                <div class="card-body">

                    <div class="row text-center">

                        <!-- Developer 1 -->
                        <div class="col-lg-4 mb-4">
                            <img src="{{ asset('img/dev1.jpg') }}" 
                                 class="rounded-circle mb-3" 
                                 width="120" height="120" 
                                 alt="Developer 1">
                            <h5 class="font-weight-bold">Arya Pratama</h5>
                            <p>Backend Developer</p>
                        </div>

                        <!-- Developer 2 -->
                        <div class="col-lg-4 mb-4">
                            <img src="{{ asset('img/dev2.jpg') }}" 
                                 class="rounded-circle mb-3" 
                                 width="120" height="120" 
                                 alt="Developer 2">
                            <h5 class="font-weight-bold">Rizky Mahendra</h5>
                            <p>Frontend Developer</p>
                        </div>

                        <!-- Developer 3 -->
                        <div class="col-lg-4 mb-4">
                            <img src="{{ asset('img/dev3.jpg') }}" 
                                 class="rounded-circle mb-3" 
                                 width="120" height="120" 
                                 alt="Developer 3">
                            <h5 class="font-weight-bold">Salsa Amelia</h5>
                            <p>UI/UX Designer</p>
                        </div>

                    </div>

                    <hr>

                    <div class="row">
                        <div class="col-lg-12 text-center">
                            <h5 class="font-weight-bold">Tentang Website</h5>
                            <p>Website ini dibuat oleh tim developer untuk kebutuhan sekolah.</p>
                        </div>
                    </div>

                </div>
            </div>

        </div>

    </div>

@endsection