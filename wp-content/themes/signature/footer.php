<!-- footer -->
<?php wp_footer(); ?>

<footer>
    <div class="topFooter">
        <a href="https://www.lacanteraresort.com">
            <img src="<?php the_field("footer_logo", "option");?>" alt="La Cantera Resort &amp; Spa"
                class="footerLogo">
        </a>
        <nav id="navBuilder">
            <?php
                $defaults = array(
                'menu' => 'Footer Menu',
                'menu_class' => 'nav navbar-nav'
                );
                wp_nav_menu($defaults);
            ?>
        </nav>
        <div class="socialStash">
            <nav id="social">
                <ul class="socLinks">
                        <?php $Case = get_field('social_media_repeater', "options");
                        if (is_array($Case)) {
                            foreach ($Case as $Case_list) { ?>
                                
                                <li><a href="<?php echo $Case_list['social_media_repeater_url']; ?>" target="_blank">
                                    <?php echo $Case_list['social_media_repeater_text']; ?></a>
                                </li>
                        <?php }
                        } ?>
                    
                    <li><span id="vertical-bar">|</span></li>
                    <li class="like"
                        onmouseover="$(this).children('.button_facebook_like').show();$(this).children('.likeBtn').hide();"
                        onmouseout="$(this).children('.button_facebook_like').hide();$(this).children('.likeBtn').show();">
                        <a class="button_facebook_like" style="display: none;" fb:like:colorscheme="dark"
                            fb:like:font="trebuchet+ms"><iframe
                                src="//www.facebook.com/plugins/like.php?href=https%3A%2F%2Fwww.facebook.com%2FSignatureSanAntonio&amp;send=false&amp;layout=button_count&amp;width=450&amp;show_faces=false&amp;font=arial&amp;colorscheme=light&amp;action=like&amp;height=21&amp;appId=437421336333052"
                                scrolling="no" frameborder="0"
                                style="border:none; overflow:hidden; width:85px; height:21px; margin-top:13px;"
                                allowtransparency="true"></iframe></a><a href="javascript:;" target="_blank" class="likeBtn" style="display: inline;">
                                    
                            <i class="fab fa-regular fa-thumbs-up"></i>
                            Like
                        </a>
                    </li>
                </ul>
            </nav>
        </div>
    </div>
</footer>

</div>

</footer>
</body>

</html>