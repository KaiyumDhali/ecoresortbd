@extends('pages.frontend.layout.App')

@section('content')
<style>
  :root{
    --primary:#1f2a44;
    --accent:#c8a45d;
    --text:#4a5568;
    --muted:#8a94a6;
    --bg:#f7f8fb;
    --white:#ffffff;
    --border:#e5e8ef;
    --radius:14px;
  }

  .contact-page{ background:var(--bg); font-family:'Poppins','Segoe UI',sans-serif; color:var(--text); }

  /* Hero */
  .contact-hero{
    margin-top:0px;
    padding:90px 0 120px;
    text-align:center;
    background:linear-gradient(135deg,#1f2a44 0%,#2d3b5f 100%);
    color:#fff;
    position:relative;
  }
  .contact-hero span.eyebrow{
    display:inline-block; letter-spacing:3px; font-size:13px;
    text-transform:uppercase; color:var(--accent); margin-bottom:12px;
  }
  .contact-hero h1{ font-size:42px; font-weight:700; margin:0 0 12px; }
  .contact-hero p{ max-width:560px; margin:0 auto; color:#cfd6e6; font-size:16px; line-height:1.7; }

  /* Wrapper card */
  .contact-wrap{ margin-top:-70px; position:relative; z-index:2; padding-bottom:70px; }
  .contact-card{
    background:var(--white); border-radius:var(--radius);
    box-shadow:0 20px 50px rgba(31,42,68,.12);
    overflow:hidden; display:flex; flex-wrap:wrap;
  }

  /* Left: info panel */
  .contact-info{
    flex:1 1 38%; background:var(--primary); color:#fff;
    padding:50px 40px; position:relative;
  }
  .contact-info h3{ font-size:24px; font-weight:600; margin:0 0 10px; }
  .contact-info > p{ color:#b9c2d8; font-size:14.5px; line-height:1.7; margin-bottom:35px; }
  .info-item{ display:flex; align-items:flex-start; margin-bottom:26px; }
  .info-icon{
    flex:0 0 46px; height:46px; border-radius:50%;
    background:rgba(200,164,93,.15); color:var(--accent);
    display:flex; align-items:center; justify-content:center;
    font-size:18px; margin-right:16px;
  }
  .info-item h4{ font-size:15px; font-weight:600; margin:0 0 4px; color:#fff; }
  .info-item p, .info-item a{ margin:0; font-size:14px; color:#b9c2d8; text-decoration:none; line-height:1.6; }
  .info-item a:hover{ color:var(--accent); }

  .contact-info .social{ margin-top:35px; }
  .contact-info .social a{
    display:inline-flex; width:38px; height:38px; border-radius:50%;
    border:1px solid rgba(255,255,255,.25); color:#fff;
    align-items:center; justify-content:center; margin-right:8px;
    transition:.3s; text-decoration:none;
  }
  .contact-info .social a:hover{ background:var(--accent); border-color:var(--accent); }

  /* Right: form */
  .contact-form-box{ flex:1 1 62%; padding:50px 45px; }
  .contact-form-box h2{ font-size:28px; font-weight:700; color:var(--primary); margin:0 0 6px; }
  .contact-form-box h2 span{ color:var(--accent); }
  .contact-form-box .sub{ color:var(--muted); margin-bottom:30px; font-size:14.5px; }

  .field{ margin-bottom:20px; }
  .field label{ display:block; font-size:13px; font-weight:600; color:var(--primary); margin-bottom:7px; }
  .field input, .field textarea{
    width:100%; padding:14px 16px; font-size:14.5px; color:var(--primary);
    border:1px solid var(--border); border-radius:10px; background:#fbfcfe;
    transition:.25s; outline:none; font-family:inherit;
  }
  .field textarea{ resize:vertical; min-height:130px; }
  .field input:focus, .field textarea:focus{
    border-color:var(--accent); background:#fff;
    box-shadow:0 0 0 4px rgba(200,164,93,.15);
  }
  .field .error{ color:#d64545; font-size:12.5px; margin-top:5px; }

  .btn-send{
    display:inline-block; padding:14px 38px; border:0; cursor:pointer;
    background:var(--accent); color:#fff; font-weight:600; font-size:14px;
    letter-spacing:1px; text-transform:uppercase; border-radius:50px;
    transition:.3s; box-shadow:0 8px 20px rgba(200,164,93,.35);
  }
  .btn-send:hover{ background:var(--primary); box-shadow:0 8px 20px rgba(31,42,68,.3); transform:translateY(-2px); }

  .alert-success-custom{
    background:#e8f6ee; color:#1e7a46; border:1px solid #bfe5cf;
    padding:12px 16px; border-radius:10px; margin-bottom:20px; font-size:14px;
  }

  /* Map */
  .contact-map{ padding-bottom:80px; }
  .contact-map .map-box{
    border-radius:var(--radius); overflow:hidden;
    box-shadow:0 15px 40px rgba(31,42,68,.1); height:380px;
  }
  .contact-map iframe{ width:100%; height:100%; border:0; }

  @media(max-width:991px){
    .contact-info,.contact-form-box{ flex:1 1 100%; padding:35px 25px; }
    .contact-hero h1{ font-size:32px; }
  }
</style>

<main class="contact-page">

  <!-- Hero -->
  <section class="contact-hero">
    <div class="container">
      <span class="eyebrow">Contact Us</span>
      <h1>Get in Touch</h1>
      <p>Have any queries? Let us know and we will get back to you as soon as possible.</p>
    </div>
  </section>

  <!-- Info + Form -->
  <section class="contact-wrap">
    <div class="container">
      <div class="contact-card">

        <!-- Left info -->
        <div class="contact-info">
          <h3>Contact Information</h3>
          <p>Reach out to us through any of the channels below. We are happy to help.</p>

          <div class="info-item">
            <div class="info-icon"><i class="fa fa-map-marker"></i></div>
            <div>
              <h4>Address</h4>
              <p>{{ $contact->company_address }}</p>
            </div>
          </div>

          <div class="info-item">
            <div class="info-icon"><i class="fa fa-envelope-o"></i></div>
            <div>
              <h4>Email</h4>
              <a href="mailto:{{ $contact->company_email }}">{{ $contact->company_email }}</a>
            </div>
          </div>

          <div class="info-item">
            <div class="info-icon"><i class="fa fa-phone"></i></div>
            <div>
              <h4>Phone</h4>
              <a href="tel:{{ $contact->company_mobile }}">{{ $contact->company_mobile }}</a>
            </div>
          </div>

          <div class="info-item">
            <div class="info-icon"><i class="fa fa-university"></i></div>
            <div>
              <h4>Dhaka Office</h4>
              <p>{{ $contact->factory_address }}</p>
            </div>
          </div>

          <div class="social">
            <a href="#"><i class="fa fa-facebook"></i></a>
            <a href="#"><i class="fa fa-twitter"></i></a>
            <a href="#"><i class="fa fa-linkedin"></i></a>
          </div>
        </div>

        <!-- Right form -->
        <div class="contact-form-box">
          <h2>Send us a <span>message</span></h2>
          <p class="sub">Fill out the form and our team will respond shortly.</p>

          @if(session('success'))
            <div class="alert-success-custom">{{ session('success') }}</div>
          @endif

          <form action="" method="POST" id="contactForm">
            @csrf
            <div class="row">
              <div class="col-md-6 field">
                <label for="name">Full Name</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" placeholder="Your name" required>
                @error('name')<div class="error">{{ $message }}</div>@enderror
              </div>
              <div class="col-md-6 field">
                <label for="phone">Phone Number</label>
                <input type="text" id="phone" name="phone" value="{{ old('phone') }}" placeholder="01XXXXXXXXX">
                @error('phone')<div class="error">{{ $message }}</div>@enderror
              </div>
            </div>

            <div class="field">
              <label for="email">Email Address</label>
              <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="you@example.com" required>
              @error('email')<div class="error">{{ $message }}</div>@enderror
            </div>

            <div class="field">
              <label for="message">Message</label>
              <textarea id="message" name="message" placeholder="Write your message here..." required>{{ old('message') }}</textarea>
              @error('message')<div class="error">{{ $message }}</div>@enderror
            </div>

            <button type="submit" class="btn-send">Send Message</button>
          </form>
        </div>

      </div>
    </div>
  </section>

  <!-- Map -->
  <section class="contact-map">
    <div class="container">
      <div class="map-box">
        <iframe
          src="https://www.google.com/maps?q=Teknaf,+Saint+Martin+Island,+Bangladesh&output=embed"
          allowfullscreen loading="lazy"></iframe>
      </div>
    </div>
  </section>

</main>
@endsection