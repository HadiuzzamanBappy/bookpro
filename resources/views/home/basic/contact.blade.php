<section class="contact_section layout_padding">
    <div class="container px-0">
        <div class="heading_container ">
            <h2 class="">
                Contact Us
            </h2>
        </div>
    </div>
    <div class="container container-bg">
        <div class="row">
            <div class="col-lg-7 col-md-6 px-0">
                <div class="map_container">
                    <div class="map-responsive">
                        <iframe
                            src="https://www.google.com/maps/embed/v1/place?key=AIzaSyA0s1a7phLN0iaD6-UE7m4qP-z21pH0eSc&q=Eiffel+Tower+Paris+France"
                            width="600" height="300" frameborder="0" style="border:0; width: 100%; height:100%"
                            allowfullscreen></iframe>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-5 px-0">
                <form class="form-horizontal" method="post" action="{{route('send.contact')}}" enctype="multipart/form-data">
                    @csrf

                    <div class="form-group row">
                        <div class="col-sm-12">
                            <input type="text" name="name" placeholder="Name" class="form-control form-control-success">
                        </div>
                    </div>
                    <div class="form-group row">
                        <div class="col-sm-12">
                            <input type="email" name="email" placeholder="Email" class="form-control form-control-success" required>
                        </div>
                    </div>
                    <div class="form-group row">
                        <div class="col-sm-12">
                            <input type="number" name="phone" placeholder="Phone" class="form-control form-control-success">
                        </div>
                    </div>
                    <div class="form-group row">
                        <div class="col-sm-12">
                            <textarea type="textarea" name="message" placeholder="Message" class="form-control form-control-success" rows="5" required></textarea>
                        </div>
                    </div>
                    <div class="form-group row">
                        <div class="col-sm-12">
                            <input type="submit" value="SEND" class="btn btn-info">
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<br><br><br>
