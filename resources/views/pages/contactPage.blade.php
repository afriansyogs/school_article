@extends('layout.layoutUser')
@section('content')
<div class="bg-cover bg-center h-96 relative" style="background-image: url('https://placehold.co/1920x400');">
    <div class="absolute inset-0 bg-black opacity-50"></div>
    <div class="container mx-auto relative z-10 flex flex-col items-center justify-center h-full text-center text-white">
        <h1 class="text-4xl font-bold">Contact Us</h1>
        <p class="mt-4">Kassapay is ready to provide the right solution according to your needs</p>
    </div>
</div>

<div class="mx-5 my-12 p-6 bg-white rounded-lg shadow-lg">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
            <h2 class="text-2xl font-bold mb-4">Hubungi kami</h2>
            <p class="mb-6">Sociis natoque penatibus et magnis dis parturient montes, nascetur ridiculus mus.</p>
            <div class="mb-4 space-y-4">
                <div class="flex items-center space-x-4">
                    <div class="btn btn-circle bg-red-500 text-white hover:bg-red-500">
                        <i class="fa-solid fa-location-dot"></i>
                    </div>
                    <div>
                        <h3 class="font-bold">Alamat</h3>
                        <p>Jl. Kr. Rejo Raya No.12A, Srondol Wetan, Kec. Banyumanik, Kota Semarang, Jawa Tengah 50263</p>
                    </div>
                </div>
                <div class="flex items-center space-x-4">
                    <div class="btn btn-circle bg-red-500 text-white hover:bg-red-500">
                        <i class="fa-solid fa-envelope"></i>
                    </div>
                    <div>
                        <h3 class="font-bold">Email</h3>
                        <p>sma4smg@gmail.com</p>
                    </div>
                </div>
                <div class="flex items-center space-x-4">
                    <div class="btn btn-circle bg-red-500 text-white hover:bg-red-500">
                        <i class="fa-solid fa-phone"></i>
                    </div>
                    <div>
                        <h3 class="font-bold">Call Us</h3>
                        <p>Phone: (024) 7471540</p>
                    </div>
                </div>
            </div>
            <h3 class="font-bold mt-6 mb-2">Follow social media kami</h3>
            <div class=" flex items-center"> 
                <div class="flex space-x-4">
                    <a href="#" class="btn btn-circle bg-blue-600 text-white hover:bg-blue-700 hover:scale-110 transition-transform duration-300 shadow-lg hover:shadow-xl">
                        <i class="fab fa-facebook-f"></i>
                    </a>
                    <a href="#" class="btn btn-circle bg-pink-500 text-white hover:bg-pink-600 hover:scale-110 transition-transform duration-300 shadow-lg hover:shadow-xl">
                        <i class="fab fa-instagram"></i>
                    </a>
                    <a href="#" class="btn btn-circle bg-blue-400 text-white hover:bg-blue-500 hover:scale-110 transition-transform duration-300 shadow-lg hover:shadow-xl">
                        <i class="fab fa-twitter"></i>
                    </a>
                    <a href="#" class="btn btn-circle bg-red-600 text-white hover:bg-red-700 hover:scale-110 transition-transform duration-300 shadow-lg hover:shadow-xl">
                        <i class="fab fa-youtube"></i>
                    </a>
                </div>
            </div>
            
            
        </div>
    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3959.4555244182616!2d110.41148687475851!3d-7.073066692929616!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e708948a82e0319%3A0x2a549e1250d521f8!2sSMA%20Negeri%204%20Semarang!5e0!3m2!1sid!2sid!4v1741121645250!5m2!1sid!2sid" width="" class="w-full" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
    </div>
</div>
@endsection