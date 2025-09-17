<?php
get_header(); ?>
    <section class="slider_section ">
      <div id="customCarousel1" class="carousel slide" data-ride="carousel">
        <div class="carousel-inner">
          <div class="carousel-item active">
            <div class="container ">
              <div class="row">
                <div class="col-md-7 col-lg-6 ">
                  <div class="detail-box">
                    <h1 style="text-align:left;font-size:3rem;font-family:'Dancing Script',cursive;">Fast Food Restaurant</h1>
                    <p style="text-align:left;max-width:500px;">Doloremque, itaque aperiam facilis rerum, commodi, temporibus sapiente ad mollitia laborum quam quisquam esse error unde. Tempora ex doloremque, labore, sunt repellat dolore, iste magni quos nihil ducimus libero ipsam.</p>
                    <div class="btn-box" style="text-align:left;">
                      <a href="" class="btn1" style="background:#ffc107;color:#222;font-weight:600;font-size:1.2rem;padding:12px 32px;border-radius:25px;">Order Now</a>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="carousel-item ">
            <div class="container ">
              <div class="row">
                <div class="col-md-7 col-lg-6 ">
                  <div class="detail-box">
                    <h1>Fast Food Restaurant</h1>
                    <p>Doloremque, itaque aperiam facilis rerum, commodi, temporibus sapiente ad mollitia laborum quam quisquam esse error unde. Tempora ex doloremque, labore, sunt repellat dolore, iste magni quos nihil ducimus libero ipsam.</p>
                    <div class="btn-box">
                      <a href="" class="btn1">Order Now</a>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="carousel-item">
            <div class="container ">
              <div class="row">
                <div class="col-md-7 col-lg-6 ">
                  <div class="detail-box">
                    <h1>Fast Food Restaurant</h1>
                    <p>Doloremque, itaque aperiam facilis rerum, commodi, temporibus sapiente ad mollitia laborum quam quisquam esse error unde. Tempora ex doloremque, labore, sunt repellat dolore, iste magni quos nihil ducimus libero ipsam.</p>
                    <div class="btn-box">
                      <a href="" class="btn1">Order Now</a>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="container">
          <ol class="carousel-indicators">
            <li data-target="#customCarousel1" data-slide-to="0" class="active"></li>
            <li data-target="#customCarousel1" data-slide-to="1"></li>
            <li data-target="#customCarousel1" data-slide-to="2"></li>
          </ol>
        </div>
      </div>
    </section>

    <section class="offer_section layout_padding-bottom">
      <div class="offer_container">
        <div class="container ">
          <div class="row">
            <div class="col-md-6  ">
              <div class="box ">
                <div class="img-box">
                  <img src="<?php echo get_template_directory_uri(); ?>/images/o1.jpg" alt="">
                </div>
                <div class="detail-box">
                  <h5>Tasty Thursdays</h5>
                  <h6><span>20%</span> Off</h6>
                  <a href="">Order Now</a>
                </div>
              </div>
            </div>
            <div class="col-md-6  ">
              <div class="box ">
                <div class="img-box">
                  <img src="<?php echo get_template_directory_uri(); ?>/images/o2.jpg" alt="">
                </div>
                <div class="detail-box">
                  <h5>Pizza Days</h5>
                  <h6><span>15%</span> Off</h6>
                  <a href="">Order Now</a>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section class="food_section layout_padding-bottom">
      <div class="container">
        <div class="heading_container heading_center">
          <h2>Our Menu</h2>
        </div>
        <ul class="filters_menu">
          <li class="active" data-filter="*">All</li>
          <li data-filter=".burger">Burger</li>
          <li data-filter=".pizza">Pizza</li>
          <li data-filter=".pasta">Pasta</li>
          <li data-filter=".fries">Fries</li>
        </ul>
        <div class="filters-content">
          <div class="row grid">
            </div>
        </div>
        <div class="btn-box">
          <a href="<?php echo get_permalink(get_page_by_title('Menu')); ?>">View More</a>
        </div>
      </div>
    </section>

    <section class="about_section layout_padding">
      <div class="container  ">
        <div class="row">
          <div class="col-md-6 d-flex align-items-center justify-content-center">
            <div class="img-box" style="display:flex;justify-content:center;align-items:center;">
              <img src="<?php echo get_template_directory_uri(); ?>/images/about-img.png" alt="" style="max-width:400px;width:100%;border-radius:30px;box-shadow:0 8px 32px rgba(0,0,0,0.12);">
            </div>
          </div>
          <div class="col-md-6 d-flex align-items-center">
            <div class="detail-box" style="width:100%;text-align:left;">
              <div class="heading_container">
                <h2 style="font-family:'Dancing Script',cursive;font-size:2.5rem;">We Are Feane</h2>
              </div>
              <p style="max-width:500px;">There are many variations of passages of Lorem Ipsum available, but the majority have suffered alteration in some form, by injected humour, or randomised words which don't look even slightly believable. If you are going to use a passage of Lorem Ipsum, you need to be sure there isn't anything embarrassing hidden in the middle of text. All</p>
              <a href="<?php echo get_permalink(get_page_by_title('About')); ?>" style="background:#ffc107;color:#222;font-weight:600;font-size:1.1rem;padding:12px 32px;border-radius:25px;display:inline-block;margin-top:20px;">Read More</a>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section class="book_section layout_padding">
      <div class="container">
        <div class="heading_container">
          <h2>Book A Table</h2>
        </div>
        <div class="row">
          <div class="col-md-6">
            <div class="form_container">
              <form>
                <div class="form-group">
                  <input type="text" class="form-control" placeholder="Your Name">
                </div>
                <div class="form-group">
                  <input type="text" class="form-control" placeholder="Phone Number">
                </div>
                <div class="form-group">
                  <input type="email" class="form-control" placeholder="Your Email">
                </div>
                <div class="form-group">
                  <select class="form-control">
                    <option>How many persons?</option>
                    <option>2</option>
                    <option>3</option>
                    <option>4</option>
                  </select>
                </div>
                <div class="form-group">
                  <input type="text" class="form-control" placeholder="dd/mm/yyyy">
                </div>
                <div class="btn_box"><button type="button">Book Now</button></div>
              </form>
            </div>
          </div>
          <div class="col-md-6">
            <div class="map_container ">
              <div id="googleMap"></div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section class="client_section layout_padding-bottom">
      <div class="container">
        <div class="heading_container heading_center psudo_white_primary mb_45">
          <h2>What Says Our Customers</h2>
        </div>
        <div class="carousel-wrap row ">
          <div class="owl-carousel client_owl-carousel">
              <div class="item">
                <div class="box">
                  <div class="img-box"><img src="<?php echo get_template_directory_uri(); ?>/images/client1.jpg" alt=""></div>
                  <div class="detail-box">
                    <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</p>
                    <h5>Moana Michell</h5>
                    <p class="small">magna aliqua</p>
                  </div>
                </div>
              </div>
              <div class="item">
                <div class="box">
                  <div class="img-box"><img src="<?php echo get_template_directory_uri(); ?>/images/client2.jpg" alt=""></div>
                  <div class="detail-box">
                    <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</p>
                    <h5>Mike Hamell</h5>
                    <p class="small">magna aliqua</p>
                  </div>
                </div>
              </div>
          </div>
        </div>
      </div>
    </section>
<?php get_footer(); ?>