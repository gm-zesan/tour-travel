@extends($location . '.layouts.app')

@section('title')
    Contact Us
@endsection


@section('content')
    <div style="position: fixed; top: -20px; left: 50%; transform: translate(-50%, -50%); background-image: linear-gradient(to right, #b5d9e7, #0092d7); color: #fff; padding: 5px 15px; border-radius: 5px; display: flex; align-items: center; gap: 10px; opacity: 0; z-index: -1;" id="success-message">
        <svg xmlns="http://www.w3.org/2000/svg" height="14" width="14" viewBox="0 0 512 512"><path fill="#ffffff" d="M256 512A256 256 0 1 0 256 0a256 256 0 1 0 0 512zM369 209L241 337c-9.4 9.4-24.6 9.4-33.9 0l-64-64c-9.4-9.4-9.4-24.6 0-33.9s24.6-9.4 33.9 0l47 47L335 175c9.4-9.4 24.6-9.4 33.9 0s9.4 24.6 0 33.9z"/></svg> Message sent successfully
    </div>
    <main class="overflow-hidden">
        <!-- home_area -->
        <div class="inner_home" style="background-image: url({{ asset(getSettingsData('141', 'image')) }});">
            <div class="container">
                <h1>{{ getSettingsData('141', 'title') }}</h1>
            </div>
        </div>
        <div class="contact_area">
            <div class="container">
                <div class="row">
                    <div class="col-lg-6 mt_50">
                        <form id="contactForm">
                            @csrf
                            <input type="text" placeholder="Your Name" name="name">
                            <input type="email" placeholder="Email Address" name="email">
                            <input type="tel" placeholder="Your Phone" name="phone">
                            <input type="text" placeholder="Subject" name="subject">
                            <textarea placeholder="Write your message" name="message"></textarea>
                            <button class="hotel_btn" type="submit">Submit</button>
                        </form>
                    </div>
                    <div class="col-lg-6 mt_50">
                        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3648.415360289522!2d90.38031907484952!3d23.87488568398683!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3755c40e62072cbf%3A0x5acdd8105c60a26a!2s11%20Road-15%2C%20Dhaka%201230!5e0!3m2!1sen!2sbd!4v1724155049378!5m2!1sen!2sbd" width="100%" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection


@push('scripts')
    <script>
        $(document).ready(function() {
            $('#contactForm').submit(function(e) {
                e.preventDefault();
                $('.error_msg').html('');
                $.ajax({
                    type: 'POST',
                    url: '{{ route("contact.message.store") }}',
                    data: $(this).serialize(),
                    success: function(response) {
                        if (response.success) {
                            setTimeout(() => {
                                document.getElementById('success-message').style.zIndex = 1024;
                                document.getElementById('success-message').style.opacity = 1;
                                document.getElementById('success-message').style.top = '40px';
                                document.getElementById('success-message').style.transition = 'all 0.3s ease-in-out';
                                setTimeout(() => {
                                    document.getElementById('success-message').style.zIndex = -1;
                                    document.getElementById('success-message').style.opacity = 0;
                                    document.getElementById('success-message').style.top = '-20px';
                                    document.getElementById('success-message').style.transition = 'all 0.3s ease-in-out';
                                }, 3000);
                            }, 100);
                            $('#contactForm')[0].reset();

                            $('html, body').animate({
                                scrollTop: 0
                            }, 100);
                        } else {
                            $.each(response.errors, function(key, value) {
                                var errorElement = $('#' + key + '_error');
                                if (errorElement.length) {
                                    errorElement.html(value);
                                    $('html, body').animate({
                                        scrollTop: errorElement.offset().top - 100
                                    }, 100);
                                }
                            });
                        }
                    }
                });
            });
        });
    </script>    
@endpush