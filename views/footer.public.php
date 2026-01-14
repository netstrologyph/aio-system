  <footer class="footer section pt-6 pt-md-8 pt-lg-10 pb-3 bg-primary text-white overflow-hidden">
    <div class="pattern top pattern-soft"></div>
    <div class="container">
        <div class="row">
            <div class="col-lg-4 mb-4 mb-lg-0">
                <a class="footer-brand mr-lg-5 d-flex" href="./index.html">
                    <img src="views/assets/img/logo-icon.png" class="mr-3" alt="Footer logo">
                    <h4><?php echo $footer__company_name; ?></h4>
                </a>
                <p class="my-4">
                <?php echo $footer__description; ?>
                <br /><br />
                <strong>Email:</strong> <?php echo $footer__email; ?>  <br />
                <strong>Phone:</strong> <?php echo $footer__phone; ?><br />
                <strong>Mailing Address:</strong> <?php echo $footer__mailing_address; ?>
                </p>
            </div>
            <div class="col-6 col-sm-3 col-lg-2 mb-4 mb-lg-0">
                <h5>Links</h5>
                <ul class="links-vertical">
                    <li><a target="_blank" href="<?php echo $footer__link1_url; ?>"><?php echo $footer__link1_caption; ?></a></li>
                </ul>
            </div>
            <div class="col-12 col-sm-6 col-lg-4">
                <h5>Subscribe</h5>
                <p class="font-small">Lorem ipsum dolor sit amet, consectetur adipiscing elit</p>
                <form action="#">
                    <div class="form-row">
                        <div class="col-8">
                            <input type="email" class="form-control mb-2" placeholder="Email Address" name="email" required>
                        </div>
                        <div class="col-4">
                            <button type="button" class="btn btn-secondary"><span>Subscribe</span></button>
                        </div>
                    </div>
                </form>
                <small class="mt-2 form-text">We’ll never share your details. See our <a href="<?php echo $footer__link1_url; ?>" class="font-weight-bold text-underline"><?php echo $footer__link1_caption; ?></a></small>
            </div>
        </div>
        <hr class="my-4 my-lg-5">
        <div class="row">
            <div class="col pb-4 mb-md-0">
                <div class="d-flex text-center justify-content-center align-items-center">
                    <p class="font-weight-normal font-small mb-0"><?php echo $footer__copyright; ?></p>
                </div>
            </div>
        </div>
    </div>
</footer>