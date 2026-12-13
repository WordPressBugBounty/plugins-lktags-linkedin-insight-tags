<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?>
<div class="lktags-faq lktags-containter">

    <?php Pagup\Lktags\Core\Plugin::view('inc/top', compact('active_tab')); ?>

    <div class="faq-container">
        <div class="lktags-q">
            <?php echo esc_html__( 'What is the Linkedin insight tag ?', 'lktags-linkedin-insight-tags' ); ?>
        </div>
        <div class="lktags-a">
            <p>
                <?php echo esc_html__( 'The LinkedIn Insight Tag is a piece of lightweight JavaScript code you can easily drop on your website. It’s quick and easy to install, and unlocks robust campaign reporting, retargeting, and deeper insights about visitors.', 'lktags-linkedin-insight-tags' ); ?>
            </p>
        </div>
    </div>

    <div class="faq-container">
        <div class="lktags-q">
            <?php echo esc_html__( 'How to create an «event»?', 'lktags-linkedin-insight-tags' ); ?>
        </div>
        <div class="lktags-a">
            <p>
                <?php echo esc_html__( 'If you want to measure events or conversions on your website, you need to add an Insight tag to the “Thank You” page or by clicking a link or other ways. LinkedIn allows you to measure the following types of events:', 'lktags-linkedin-insight-tags' ); ?>
            </p>

            <ul>
                <li><?php echo esc_html__( 'Add to cart.', 'lktags-linkedin-insight-tags' ); ?></li>
                <li><?php echo esc_html__( 'Download.', 'lktags-linkedin-insight-tags' ); ?></li>
                <li><?php echo esc_html__( 'Install.', 'lktags-linkedin-insight-tags' ); ?></li>
                <li><?php echo esc_html__( 'Lead.', 'lktags-linkedin-insight-tags' ); ?></li>
                <li><?php echo esc_html__( 'Purchase.', 'lktags-linkedin-insight-tags' ); ?></li>
                <li><?php echo esc_html__( 'Sign up.', 'lktags-linkedin-insight-tags' ); ?></li>
                <li><?php echo esc_html__( 'Custom event.', 'lktags-linkedin-insight-tags' ); ?></li>
            </ul>

            <p>
                <?php echo esc_html__( 'OR, for some specific needs, you can also add your Linkedin insight tag on all your web pages (with our main feature) and add a custom event pixel on a dedicated page with our Post META Box feature', 'lktags-linkedin-insight-tags' ); ?>
            </p>

        </div>
    </div>

    <div class="faq-container">
        <div class="lktags-q">
            <?php echo esc_html__( 'How to find the Linkedin Insight ID (partner ID) ?', 'lktags-linkedin-insight-tags' ); ?>
        </div>
        <div class="lktags-a">
            <p>
                <b><?php echo esc_html__( 'Log into the LinkedIn Campaign Manager.', 'lktags-linkedin-insight-tags' ); ?></b>
            </p>

            <p>
                <?php echo esc_html__( 'First, head to the LinkedIn Marketing Solutions page. From the “Advertising” dropdown menu, we’ll want to select “Sign in to Campaign Manager.” If you don’t have a LinkedIn business account, then sign up for one now. Once that’s complete, head into the Campaign Manager!', 'lktags-linkedin-insight-tags' ); ?>
            </p>
            <p>
                <b><?php echo esc_html__( 'Create an Ad Account.', 'lktags-linkedin-insight-tags' ); ?></b>
            </p>

            <p>
                <?php echo esc_html__( 'Next, create an Ad Account in order to access the LinkedIn Insight Tag. It will ask for some currency information, but no payment is currently required to access the Insight Tag. Once the Ad Account is created, it’s time to find the tag.', 'lktags-linkedin-insight-tags' ); ?>
            </p>

            <p>
                <b><?php echo esc_html__( 'Get the LinkedIn Data Partner ID.', 'lktags-linkedin-insight-tags' ); ?></b>
            </p>

            <p>
                <?php echo esc_html__( 'Inside of the Campaign Manager for the given Ad Account, open the “Account Assets” dropdown Menu. From there, select “Insight Tag” and move on to the specific tag! In the code that makes up the tag, find the variable named “_linkedin_data_partner_id” and get the number from that. In our case, it would be "21653" (for example) - however, make sure to use the number given directly inside of the tag! ', 'lktags-linkedin-insight-tags' ); ?>
            </p>
        </div>
    </div>

    <div class="faq-container">
        <div class="lktags-q">
            <?php echo esc_html__( 'How to make sure that the LinkedIn tag is properly added?', 'lktags-linkedin-insight-tags' ); ?>
        </div>
        <div class="lktags-a">
            <p>
                <?php echo esc_html__( 'To ensure that the LinkedIn tag has been properly implemented, you must add the domain for approval. To do this, go to the Insight Tag page, and on the right side, you must add your domain. WWW is not required. Once users enter your website, the tag will recognize and start running. At this point, you will see that LinkedIn has confirmed your domain.', 'lktags-linkedin-insight-tags' ); ?>
            </p>

        </div>
    </div>

</div>
