<div class="container mt-5 bg-light p-4 rounded">
    @include('layouts.partials.messages')
    <div class="row">
        <div class="col-md-6 col-sm-12 my-3 px-5">
            <h1>Get In Touch With Us</h1>
            <p>We value your feedback, inquiries, and suggestions. Feel free to reach out to us through any of the following channels:
            </p>
            <div class="d-flex mt-5">
                <div>
                    <img style="width: 40px;" src="{{asset("images/whatsapp.svg")}}" alt="icon">
                </div>
                <div class="txt px-3">
                    <p class="mb-0"><b> Whatsapp</b><br>
                        <a href="whatsapp://send?phone=+923000313404&text=Hello%20PaperMaker!">+923014401380</a><br/>
                        <a href="whatsapp://send?phone=+923000313404&text=Hello%20PaperMaker!">+923000313404</a>
                    </p>
                </div>
            </div>
            <div class="d-flex mt-4">
                <div>
                    <img style="width: 40px;" src="{{asset("images/envelope.svg")}}" alt="icon">
                </div>
                <div class="txt px-3">
                    <p class="mb-0"><b> Email</b><br>
                        <a href="mailto:faisalhashmi4772@gmail.com">faisalhashmi4772@gmail.com</a>
                    </p>
                </div>
            </div>
            <div class="d-flex mt-4">
                <div>
                    <img style="width: 40px;" src="{{asset("images/linkedin.svg")}}" alt="icon">
                </div>
                <div class="txt px-3">
                    <p class="mb-0"><b> Linked in</b><br>
                        <a href="https://www.linkedin.com/in/faisalshah404/" target="_blank">linkedin.com/in/faisalshah404</a>
                    </p>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-sm-12 my-3">
            <form class="contact-us-form" action="{{route('home.contact-us-save')}}" method="post">
                @csrf
                <input type="text" name="name" class="form-control mt-3" required placeholder="Name">
                <input type="email" name="email" class="form-control  mt-3" required placeholder="Email">
                <input type="text" name="phone" class="form-control  mt-3" required placeholder="Phone">
                <textarea name="message" class="form-control mt-3" rows="3" required placeholder="Message..."></textarea>
                <button type="submit" class="form-control btn btn-primary mt-3">Send Message</button>
            </form>
        </div>
    </div>
</div>
