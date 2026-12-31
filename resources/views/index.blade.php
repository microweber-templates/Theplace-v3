<?php

/*

type: layout
content_type: static
name: Home
position: 1
description: Home

*/

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    {!! meta_tags_head() !!}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Jost:wght@300;400;500;600;700&display=swap">
    <link rel="stylesheet" href="{{ asset('packages/microweber-css-framework-bootstrap/css/mw-framework.css') }}" type="text/css">
    <link rel="stylesheet" href="{{ template_asset('design-styles/design-vars.css') }}">
    <link rel="stylesheet" href="{{ template_asset('css/theplace.css') }}?v=theplace1">
    <link rel="stylesheet" href="/vendor/microweber-packages/frontend-assets-libs/mdi/css/materialdesignicons.min.css">
</head>
<body class="Theplace">

    <header class="edit tp-header" rel="global" field="theplace_header">
        <div class="tp-wrap">
            <a class="tp-brand" href="#top" aria-label="The Place"><i class="mdi mdi-silverware-fork-knife"></i></a>
            <nav class="tp-nav" aria-label="Primary">
                <a href="#top">Home</a>
                <a href="#story">Our Story</a>
                <a href="#menu">Menu</a>
                <a href="#reservations">Reservations</a>
                <a href="#recipes">Blog</a>
                <a href="#contact">Contact Us</a>
            </nav>
            <span class="tp-reserve-phone">For reservation: <b>+359 123 456 789</b></span>
        </div>
    </header>

    <main id="top">
        <div class="edit main-content" data-layout-container rel="content" field="content">

            <section class="tp-hero" style="background-image:url('{{ template_asset('img/hero-steak.jpg') }}')">
                <div class="tp-hero-inner">
                    <span class="tp-eyebrow">Wine and Diner</span>
                    <h1>Restaurant</h1>
                    <p>The favorite place for steaks. Mature minimum of 28 days in appropriate conditions, grilled to perfection.</p>
                    <div class="tp-hero-actions">
                        <a class="tp-btn" href="#reservations">Make Reservation</a>
                        <a class="tp-btn" href="#menu">See Our Menu</a>
                    </div>
                </div>
            </section>

            <section class="tp-section" id="story">
                <div class="tp-wrap">
                    <span class="tp-eyebrow">Tasty and Healthy</span>
                    <h2 class="tp-title">Our Story</h2>
                    <p class="tp-lead">Our reputable restaurant is ready to satisfy even your most sophisticated taste. Top cooks from all over the world visit and cook for you the best specialties for a week. Come and enjoy delicious delicacies.</p>
                    <div class="row g-4 tp-story-media">
                        <div class="col-12 col-md-6">
                            <img src="{{ template_asset('img/story-kitchen.png') }}" alt="Chefs working in the kitchen">
                        </div>
                        <div class="col-12 col-md-6">
                            <img src="{{ template_asset('img/story-interior.png') }}" alt="The Place restaurant interior">
                        </div>
                    </div>
                    <div class="tp-signature">
                        <small>Cheff John Doe</small>
                        <span>The Place</span>
                    </div>
                </div>
            </section>

            <section class="tp-section tp-section--muted" id="products">
                <div class="tp-wrap">
                    <div class="tp-split">
                        <div style="flex:1">
                            <span class="tp-eyebrow">Tasty and Healthy</span>
                            <h2 class="tp-title">Products</h2>
                            <p>We use only selected products to maintain the high level of our cuisine. The best and fresh spices contribute to the taste of the dishes we make and their right combination is a guarantee of excellent results.</p>
                            <a class="tp-btn tp-btn--ink" href="#recipes">View Our Blog</a>
                        </div>
                        <div style="flex:1">
                            <img src="{{ template_asset('img/products-salad.jpg') }}" alt="Fresh salad with seasonal vegetables">
                        </div>
                    </div>
                </div>
            </section>

            <section class="tp-quote" style="background-image:url('{{ template_asset('img/testimonials-bg.jpg') }}')">
                <div class="tp-quote-inner">
                    <div class="tp-quote-avatars">
                        <img src="{{ template_asset('img/dish-greens.jpg') }}" alt="">
                        <img src="{{ template_asset('img/dish-sushi.jpg') }}" alt="">
                        <img src="{{ template_asset('img/dish-ribs.jpg') }}" alt="">
                    </div>
                    <p>I recommend this place. I like the atmosphere and the food, the good service and the rich menu. You really did manage to satisfy my taste by offering me delicious food and good wine. I thank the owner and the staff for the great outing.</p>
                    <cite>Ema Adress</cite>
                </div>
            </section>

            <section class="tp-section" id="menu">
                <div class="tp-wrap">
                    <span class="tp-eyebrow">Tasty and Healthy</span>
                    <h2 class="tp-title">Our Menu</h2>
                    <p class="tp-lead">Our menu is prepared by the special advice of Cheff Manchev. All the products we use to prepare the dishes are environmentally friendly, healthy and delicious.</p>
                    <div class="row g-4">
                        <div class="col-12 col-md-6">
                            <div class="tp-menu-row"><h4>Mussales Soup</h4><span class="tp-dots"></span><span class="tp-price">$ 23.00</span><p>A rich, aromatic broth of fresh mussels simmered with garlic, white wine and herbs.</p></div>
                            <div class="tp-menu-row"><h4>Italian Spaghetti</h4><span class="tp-dots"></span><span class="tp-price">$ 12.00</span><p>Classic hand-rolled pasta tossed in our slow-cooked tomato and basil sauce.</p></div>
                            <div class="tp-menu-row"><h4>Beef Burger</h4><span class="tp-dots"></span><span class="tp-price">$ 10.00</span><p>Char-grilled prime beef with melted cheese and crisp salad in a toasted brioche bun.</p></div>
                            <div class="tp-menu-row"><h4>Stuffed Strawberry</h4><span class="tp-dots"></span><span class="tp-price">$ 15.00</span><p>Sweet strawberries filled with mascarpone cream and finished with dark chocolate.</p></div>
                        </div>
                        <div class="col-12 col-md-6">
                            <div class="tp-menu-row"><h4>Sicilian Meatballs</h4><span class="tp-dots"></span><span class="tp-price">$ 25.00</span><p>Tender beef-and-pork meatballs braised in a fragrant Sicilian tomato sauce.</p></div>
                            <div class="tp-menu-row"><h4>Seafood Salad</h4><span class="tp-dots"></span><span class="tp-price">$ 17.00</span><p>Chilled prawns, calamari and mussels over crisp greens with a lemon dressing.</p></div>
                            <div class="tp-menu-row"><h4>Roast Chicken</h4><span class="tp-dots"></span><span class="tp-price">$ 23.00</span><p>Herb-roasted free-range chicken with golden potatoes and seasonal vegetables.</p></div>
                            <div class="tp-menu-row"><h4>Grilled Fish</h4><span class="tp-dots"></span><span class="tp-price">$ 37.00</span><p>Fresh catch of the day grilled over an open flame with olive oil and lemon.</p></div>
                        </div>
                    </div>
                </div>
            </section>

            <section class="tp-section tp-section--muted">
                <div class="tp-wrap">
                    <div class="row g-4">
                        <div class="col-6 col-md-3">
                            <div class="tp-feature"><div class="tp-ic"><i class="mdi mdi-leaf"></i></div><h5>Fresh Ingredients</h5><p>Locally sourced produce delivered daily and prepared the moment you order.</p></div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="tp-feature"><div class="tp-ic"><i class="mdi mdi-food-apple"></i></div><h5>Healthy Meals</h5><p>Balanced dishes made with wholesome ingredients and no hidden extras.</p></div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="tp-feature"><div class="tp-ic"><i class="mdi mdi-silverware-variant"></i></div><h5>Mediterranean Taste</h5><p>Sun-ripened flavours and time-honoured recipes from across the coast.</p></div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="tp-feature"><div class="tp-ic"><i class="mdi mdi-heart-outline"></i></div><h5>Eating Well</h5><p>Generous portions that are as good for you as they are satisfying.</p></div>
                        </div>
                    </div>
                </div>
            </section>

            <section class="tp-section tp-section--dark" id="reservations">
                <div class="tp-wrap">
                    <span class="tp-eyebrow">Reservation Online</span>
                    <h2 class="tp-title">Reservations</h2>
                    <p class="tp-lead">Book your table online. Our team will confirm your reservation and make sure your evening at The Place is one to remember.</p>
                    <form class="tp-form" action="#" method="post" onsubmit="return false">
                        <div class="row g-3">
                            <div class="col-12 col-md-6"><input type="text" name="name" placeholder="Name*"></div>
                            <div class="col-12 col-md-6"><input type="tel" name="phone" placeholder="Phone*"></div>
                            <div class="col-12 col-md-6"><input type="date" name="date" placeholder="Date"></div>
                            <div class="col-12 col-md-6"><input type="time" name="time" placeholder="Time Clock*"></div>
                            <div class="col-12 col-md-6"><input type="number" name="seats" placeholder="Seats*"></div>
                            <div class="col-12 col-md-6"><input type="email" name="email" placeholder="Email*"></div>
                            <div class="col-12"><input type="text" name="notes" placeholder="Do you have any notes?"></div>
                        </div>
                        <div class="tp-form-actions">
                            <button class="tp-btn tp-btn--accent" type="submit">Reserve</button>
                        </div>
                    </form>
                </div>
            </section>

            <section>
                <div class="tp-gallery">
                    <a href="{{ template_asset('img/dish-ribs.jpg') }}"><img src="{{ template_asset('img/dish-ribs.jpg') }}" alt="Grilled ribs plate"></a>
                    <a href="{{ template_asset('img/dish-sushi.jpg') }}"><img src="{{ template_asset('img/dish-sushi.jpg') }}" alt="Sushi platter"></a>
                    <a href="{{ template_asset('img/dish-greens.jpg') }}"><img src="{{ template_asset('img/dish-greens.jpg') }}" alt="Green salad"></a>
                    <a href="{{ template_asset('img/dish-brokoli.jpg') }}"><img src="{{ template_asset('img/dish-brokoli.jpg') }}" alt="Broccoli dish"></a>
                    <a href="{{ template_asset('img/dish-seeds.jpg') }}"><img src="{{ template_asset('img/dish-seeds.jpg') }}" alt="Seeds and grains"></a>
                </div>
            </section>

            <section class="tp-section">
                <div class="tp-wrap">
                    <div class="tp-chef">
                        <div class="tp-chef-media"><img src="{{ template_asset('img/chef.png') }}" alt="Our head chef"></div>
                        <div>
                            <span class="tp-eyebrow">Tasty and Healthy</span>
                            <h2 class="tp-title">Our Cheff</h2>
                            <p style="color:#6a6a6a;line-height:1.9">Our menu is prepared by the special advice of Cheff Manchev. All the products we use to prepare the dishes are environmentally friendly, healthy and delicious. Every plate is crafted with care, from the first cut to the final garnish.</p>
                            <a class="tp-btn tp-btn--ink" href="#recipes">View Our Blog</a>
                        </div>
                    </div>
                </div>
            </section>

            <section class="tp-section tp-section--muted" id="recipes">
                <div class="tp-wrap">
                    <span class="tp-eyebrow">From Our Blog</span>
                    <h2 class="tp-title">Special Recipes</h2>
                    <p class="tp-lead">Discover our chef's favourite dishes and the stories behind them.</p>
                    <module type="posts" template="skin-1" limit="3" />
                    <div class="row g-4" style="margin-top:10px">
                        <div class="col-12 col-md-4">
                            <article class="tp-card"><img src="{{ template_asset('img/dish-ribs.jpg') }}" alt=""><div class="tp-card-body"><h4>Italian Famous Pasta with Meat and Cheese</h4><p>Our chef shares the secret to a rich, comforting pasta the whole family will love.</p><small>3 Comments</small></div></article>
                        </div>
                        <div class="col-12 col-md-4">
                            <article class="tp-card"><img src="{{ template_asset('img/dish-sushi.jpg') }}" alt=""><div class="tp-card-body"><h4>Top 10 Best Recipes for Taste and Healthy Desserts</h4><p>Sweet treats that are light, wholesome and surprisingly simple to make at home.</p><small>2 Comments</small></div></article>
                        </div>
                        <div class="col-12 col-md-4">
                            <article class="tp-card"><img src="{{ template_asset('img/dish-greens.jpg') }}" alt=""><div class="tp-card-body"><h4>How to Make a Renovated and Fine Steak with Marinade</h4><p>Master the perfect marinade and cooking time for a tender, flavourful steak every time.</p><small>1 Comment</small></div></article>
                        </div>
                    </div>
                </div>
            </section>

        </div>
    </main>

    <footer class="edit tp-footer" id="contact" rel="global" field="theplace_footer">
        <div class="tp-wrap">
            <div class="row g-4">
                <div class="col-12 col-md-4">
                    <h5>Twitter Feed</h5>
                    <p>Yohan J. Rodriguez <b>@base64</b><br>https://goo.gl/HWcdR<br>Ado Azizan <b>@tahura</b></p>
                </div>
                <div class="col-12 col-md-4 tp-foot-brand">
                    <a class="tp-brand" href="#top" aria-label="The Place"><i class="mdi mdi-silverware-fork-knife"></i></a>
                    <p>Orders for parties, requests for meals ahead.</p>
                    <p>+359 878 123 456<br>info@theplace.email<br>Sofia 1000, Bulgaria, Main Street 99</p>
                    <div class="tp-foot-social" style="justify-content:center">
                        <module type="social_links" template="skin-1" />
                    </div>
                </div>
                <div class="col-12 col-md-4">
                    <h5>From Instagram</h5>
                    <div class="row g-2">
                        <div class="col-4"><img src="{{ template_asset('img/dish-ribs.jpg') }}" alt=""></div>
                        <div class="col-4"><img src="{{ template_asset('img/dish-sushi.jpg') }}" alt=""></div>
                        <div class="col-4"><img src="{{ template_asset('img/dish-greens.jpg') }}" alt=""></div>
                        <div class="col-4"><img src="{{ template_asset('img/dish-brokoli.jpg') }}" alt=""></div>
                        <div class="col-4"><img src="{{ template_asset('img/dish-seeds.jpg') }}" alt=""></div>
                        <div class="col-4"><img src="{{ template_asset('img/products-salad.jpg') }}" alt=""></div>
                    </div>
                </div>
            </div>
            <div class="tp-foot-bottom">
                <p>It's Laravel based CMS so it's easy to learn. &copy; All Rights Reserved.</p>
            </div>
        </div>
    </footer>

    <button id="tp-to-top" class="tp-to-top" type="button" aria-label="Back to top"><i class="mdi mdi-arrow-up"></i></button>

    <script>
    (function () {
        var toTop = document.getElementById('tp-to-top');
        if (toTop) {
            toTop.addEventListener('click', function () {
                window.scrollTo({ top: 0, behavior: 'smooth' });
            });
        }
    })();
    </script>

</body>
</html>
