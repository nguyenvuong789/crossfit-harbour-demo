<?php
/**
 * Template Name: CrossFit Harbour Landing
 *
 * @package CrossFitHarbourLanding
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function cfh_current_lang() {
	if ( function_exists( 'pll_current_language' ) ) {
		$lang = pll_current_language( 'slug' );
		return $lang ? $lang : 'en';
	}

	return 'en';
}

function cfh_text( $en, $vi ) {
	return 'vi' === cfh_current_lang() ? $vi : $en;
}

function cfh_field( $name, $default = '' ) {
	if ( function_exists( 'get_field' ) ) {
		$value = get_field( $name );
		if ( null !== $value && '' !== $value && false !== $value ) {
			return $value;
		}
	}

	return $default;
}

function cfh_asset( $path ) {
	return CFH_THEME_URI . '/assets/' . ltrim( $path, '/' );
}

function cfh_language_switcher() {
	$current = cfh_current_lang();
	$langs   = array(
		'en' => home_url( '/' ),
		'vi' => home_url( '/vi/' ),
	);

	if ( function_exists( 'pll_the_languages' ) ) {
		$pll_langs = pll_the_languages(
			array(
				'raw'           => 1,
				'hide_if_empty' => 0,
			)
		);

		if ( is_array( $pll_langs ) ) {
			foreach ( $pll_langs as $slug => $language ) {
				$langs[ $slug ] = $language['url'];
			}
		}
	}

	?>
	<nav class="cfh-lang" aria-label="<?php echo esc_attr__( 'Language switcher', 'crossfit-harbour-landing' ); ?>">
		<a class="cfh-lang__item <?php echo 'en' === $current ? 'is-active' : ''; ?>" href="<?php echo esc_url( $langs['en'] ); ?>">EN</a>
		<span class="cfh-lang__divider" aria-hidden="true">|</span>
		<a class="cfh-lang__item <?php echo 'vi' === $current ? 'is-active' : ''; ?>" href="<?php echo esc_url( $langs['vi'] ); ?>">VI</a>
	</nav>
	<?php
}

$booking_url  = cfh_field( 'cfh_booking_url', 'https://crossfitharbour.as.me/schedule/49265179/?appointmentTypeIds[]=49879222' );
$phone        = cfh_field( 'cfh_phone', '+84 879 637 132' );
$phone_digits = preg_replace( '/\D+/', '', $phone );
$whatsapp_url = cfh_field( 'cfh_whatsapp_url', 'https://wa.me/' . $phone_digits );
$email        = cfh_field( 'cfh_email', 'info@crossfitharbour.com' );
$instagram   = cfh_field( 'cfh_instagram_url', 'https://www.instagram.com/crossfitharbour/' );
$facebook    = cfh_field( 'cfh_facebook_url', 'https://www.facebook.com/crossfitharbour' );
$map_url      = cfh_field( 'cfh_map_url', 'https://maps.app.goo.gl/VNSh9wJPsATaLPGq7' );
$address      = cfh_field( 'cfh_address', '23 Tran Bach Dang, Phuoc My, Ngu Hanh Son, Da Nang 50000' );
$logo         = cfh_field( 'cfh_logo', cfh_asset( 'images/logo.png' ) );
$hero_image   = cfh_field( 'cfh_hero_image', cfh_asset( 'images/gym-facade.jpeg' ) );
$about_image  = cfh_field( 'cfh_about_image', cfh_asset( 'images/community.png' ) );

$programs = array(
	array(
		'title' => cfh_text( 'CrossFit', 'CrossFit' ),
		'copy'  => cfh_text( 'Coach-led 60-minute classes built for every level. Train hard, move well, and scale every workout safely.', 'Lớp 60 phút có coach hướng dẫn, phù hợp mọi trình độ. Tập mạnh, di chuyển đúng, và điều chỉnh bài theo khả năng.' ),
		'image' => cfh_asset( 'images/crossfit-action.png' ),
	),
	array(
		'title' => cfh_text( 'Personal Training', 'Huấn luyện cá nhân' ),
		'copy'  => cfh_text( 'One-on-one coaching for specific goals, better technique, and faster progress with a plan that fits your schedule.', 'Huấn luyện 1-1 theo mục tiêu riêng, cải thiện kỹ thuật và tiến bộ nhanh hơn với lịch tập linh hoạt.' ),
		'image' => cfh_asset( 'images/rower.png' ),
	),
	array(
		'title' => cfh_text( 'Open Gym', 'Open Gym' ),
		'copy'  => cfh_text( 'Train your own program outside class hours in a serious, well-equipped CrossFit space.', 'Tự tập giáo án riêng ngoài giờ lớp trong không gian CrossFit đầy đủ dụng cụ và đúng chất.' ),
		'image' => cfh_asset( 'images/rings.png' ),
	),
);

$team = array(
	array(
		'name' => 'Pete Tran',
		'role' => cfh_text( 'Owner / Coach · CrossFit L1', 'Owner / Coach · CrossFit L1' ),
		'bio'  => cfh_text( 'Over ten years across powerlifting, functional fitness, and Olympic weightlifting.', 'Hơn 10 năm kinh nghiệm powerlifting, functional fitness và Olympic weightlifting.' ),
	),
	array(
		'name' => 'James Barragan',
		'role' => cfh_text( 'Coach · CrossFit L1', 'Coach · CrossFit L1' ),
		'bio'  => cfh_text( 'Former Division 1 baseball athlete and private instructor with years of coaching experience.', 'Cựu vận động viên bóng chày Division 1 và huấn luyện viên cá nhân nhiều kinh nghiệm.' ),
	),
	array(
		'name' => 'Andrew Sims',
		'role' => cfh_text( 'Coach', 'Coach' ),
		'bio'  => cfh_text( 'Verified on the official CrossFit affiliate profile.', 'Đã được xác minh trên hồ sơ affiliate chính thức của CrossFit.' ),
	),
	array(
		'name' => 'Chi Cuong Tran',
		'role' => cfh_text( 'Owner', 'Owner' ),
		'bio'  => cfh_text( 'Verified on the official CrossFit affiliate profile.', 'Đã được xác minh trên hồ sơ affiliate chính thức của CrossFit.' ),
	),
	array(
		'name' => cfh_text( 'New Coach Unlocking Soon', 'Coach mới sắp ra mắt' ),
		'role' => cfh_text( 'Team profile pending', 'Đang cập nhật hồ sơ' ),
		'bio'  => cfh_text( 'A deliberate placeholder until the gym confirms the next coach profile.', 'Placeholder có chủ đích cho đến khi gym xác nhận hồ sơ coach tiếp theo.' ),
		'soon' => true,
	),
);

$schedule = array(
	'1' => array(
		'label' => cfh_text( 'Monday', 'Thứ 2' ),
		'items' => array(
			array( '6:00', 'CrossFit' ),
			array( '7:15', cfh_text( 'CrossFit for Women', 'CrossFit cho nữ' ), 'women' ),
			array( '8:30', 'CrossFit' ),
			array( '17:30', 'CrossFit' ),
			array( '18:30', 'CrossFit' ),
		),
	),
	'2' => array(
		'label' => cfh_text( 'Tuesday', 'Thứ 3' ),
		'items' => array(
			array( '6:00', 'CrossFit' ),
			array( '7:15', cfh_text( 'CrossFit for Women', 'CrossFit cho nữ' ), 'women' ),
			array( '8:30', 'CrossFit' ),
			array( '17:30', 'CrossFit' ),
			array( '18:30', 'CrossFit' ),
		),
	),
	'3' => array(
		'label' => cfh_text( 'Wednesday', 'Thứ 4' ),
		'items' => array(
			array( '6:00', 'CrossFit' ),
			array( '8:30', 'CrossFit' ),
			array( '17:30', 'CrossFit' ),
			array( '18:30', 'CrossFit' ),
		),
	),
	'4' => array(
		'label' => cfh_text( 'Thursday', 'Thứ 5' ),
		'items' => array(
			array( '6:00', 'CrossFit' ),
			array( '7:15', cfh_text( 'CrossFit for Women', 'CrossFit cho nữ' ), 'women' ),
			array( '8:30', 'CrossFit' ),
			array( '17:30', 'CrossFit' ),
			array( '18:30', 'CrossFit' ),
		),
	),
	'5' => array(
		'label' => cfh_text( 'Friday', 'Thứ 6' ),
		'items' => array(
			array( '6:00', 'CrossFit' ),
			array( '8:30', 'CrossFit' ),
			array( '17:30', 'CrossFit' ),
			array( '18:30', 'CrossFit' ),
		),
	),
	'6' => array(
		'label' => cfh_text( 'Saturday', 'Thứ 7' ),
		'items' => array(
			array( '7:00', 'CrossFit' ),
			array( '9:15', 'CrossFit' ),
		),
	),
);

$testimonials = array(
	array(
		'name'  => 'Paul Litvinenko',
		'quote' => cfh_text( 'Pete and Megan run a fantastic CrossFit gym with a personal touch. After two months I felt stronger, better aligned, and more energized.', 'Pete và Megan vận hành một phòng CrossFit rất có tâm. Sau hai tháng, tôi thấy khỏe hơn, tư thế tốt hơn và nhiều năng lượng hơn.' ),
	),
	array(
		'name'  => 'Chris Uzhca',
		'quote' => cfh_text( 'A welcoming atmosphere, structured workouts, and everything you need for serious training with a strong sense of community.', 'Không khí thân thiện, bài tập có cấu trúc, đủ dụng cụ để tập nghiêm túc và cộng đồng rất gắn kết.' ),
	),
	array(
		'name'  => 'Maya Walsh',
		'quote' => cfh_text( 'We dropped in for two classes and felt immediately welcome. Clear coaching, great workouts, and real camaraderie.', 'Chúng tôi drop-in hai buổi và được chào đón rất nhiệt tình. Coach hướng dẫn rõ, bài tập tốt và tinh thần cộng đồng rất thật.' ),
	),
);

?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class( 'cfh-body' ); ?>>
<?php wp_body_open(); ?>

<a class="cfh-skip-link" href="#main"><?php echo esc_html( cfh_text( 'Skip to content', 'Bỏ qua điều hướng' ) ); ?></a>

<header class="cfh-header" data-cfh-header>
	<a class="cfh-brand" href="#hero" aria-label="CrossFit Harbour">
		<img src="<?php echo esc_url( $logo ); ?>" alt="CrossFit Harbour logo">
		<span>
			<strong>CrossFit</strong>
			<b>Harbour</b>
		</span>
	</a>

	<nav class="cfh-nav" aria-label="<?php echo esc_attr__( 'Primary navigation', 'crossfit-harbour-landing' ); ?>">
		<a href="#about"><?php echo esc_html( cfh_text( 'About', 'Giới thiệu' ) ); ?></a>
		<a href="#programs"><?php echo esc_html( cfh_text( 'Programs', 'Chương trình' ) ); ?></a>
		<a href="#schedule"><?php echo esc_html( cfh_text( 'Schedule', 'Lịch tập' ) ); ?></a>
		<a href="#contact"><?php echo esc_html( cfh_text( 'Contact', 'Liên hệ' ) ); ?></a>
	</nav>

	<div class="cfh-header__actions">
		<?php cfh_language_switcher(); ?>
		<a class="cfh-btn cfh-btn--small cfh-btn--primary" href="<?php echo esc_url( $booking_url ); ?>" target="_blank" rel="noopener noreferrer">
			<?php echo esc_html( cfh_text( 'Book a class', 'Đặt lịch tập' ) ); ?>
		</a>
	</div>
</header>

<main id="main">
	<section id="hero" class="cfh-hero">
		<div class="cfh-hero__image" style="background-image:url('<?php echo esc_url( $hero_image ); ?>')"></div>
		<div class="cfh-hero__shade"></div>
		<div class="cfh-hero__content">
			<p class="cfh-kicker"><?php echo esc_html( cfh_field( 'cfh_hero_kicker', cfh_text( 'Da Nang · Vietnam', 'Đà Nẵng · Việt Nam' ) ) ); ?></p>
			<h1><?php echo esc_html( cfh_field( 'cfh_hero_title', cfh_text( 'The best hour of your day.', 'Giờ tập đáng giá nhất trong ngày.' ) ) ); ?></h1>
			<p class="cfh-hero__copy"><?php echo esc_html( cfh_field( 'cfh_hero_copy', cfh_text( 'Coach-led CrossFit, personal training, and open gym access for locals, expats, and travelers who want to train hard by the beach.', 'CrossFit có coach hướng dẫn, huấn luyện cá nhân và open gym cho người địa phương, expat và khách du lịch muốn tập nghiêm túc gần biển.' ) ) ); ?></p>
			<div class="cfh-cta-row">
				<a class="cfh-btn cfh-btn--primary" href="<?php echo esc_url( $booking_url ); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html( cfh_text( 'Book a class', 'Đặt lịch tập' ) ); ?></a>
				<a class="cfh-btn cfh-btn--ghost" href="<?php echo esc_url( $whatsapp_url ); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html( cfh_text( 'Chat WhatsApp', 'Nhắn WhatsApp' ) ); ?></a>
			</div>
		</div>
	</section>

	<section id="about" class="cfh-section cfh-section--light">
		<div class="cfh-shell cfh-about">
			<div>
				<p class="cfh-kicker"><?php echo esc_html( cfh_text( 'About', 'Giới thiệu' ) ); ?></p>
				<h2><?php echo esc_html( cfh_text( 'Built for people who show up.', 'Dành cho những người thật sự bước vào tập.' ) ); ?></h2>
			</div>
			<div class="cfh-about__body">
				<p><?php echo esc_html( cfh_text( 'CrossFit Harbour was born in Da Nang in 2023 with a simple idea: serious training should still feel personal, welcoming, and built around real progress.', 'CrossFit Harbour ra đời tại Đà Nẵng năm 2023 với một ý tưởng đơn giản: tập luyện nghiêm túc vẫn phải cá nhân, thân thiện và hướng đến tiến bộ thật.' ) ); ?></p>
				<div class="cfh-more" data-cfh-more hidden>
					<p><?php echo esc_html( cfh_text( 'The gym brings together locals, expats, and travelers through coach-led classes, personal training, and a community that makes consistency easier.', 'Gym kết nối người địa phương, expat và khách du lịch qua các lớp có coach hướng dẫn, huấn luyện cá nhân và một cộng đồng giúp việc duy trì tập luyện dễ hơn.' ) ); ?></p>
				</div>
				<button class="cfh-link-button" type="button" data-cfh-more-toggle data-more="<?php echo esc_attr( cfh_text( 'Read more', 'Đọc thêm' ) ); ?>" data-less="<?php echo esc_attr( cfh_text( 'Show less', 'Thu gọn' ) ); ?>">
					<?php echo esc_html( cfh_text( 'Read more', 'Đọc thêm' ) ); ?>
				</button>
			</div>
			<img class="cfh-about__image" src="<?php echo esc_url( $about_image ); ?>" alt="<?php echo esc_attr( cfh_text( 'CrossFit Harbour community training', 'Cộng đồng CrossFit Harbour tập luyện' ) ); ?>">
		</div>
	</section>

	<section id="programs" class="cfh-section cfh-section--dark">
		<div class="cfh-shell">
			<div class="cfh-section__head">
				<p class="cfh-kicker"><?php echo esc_html( cfh_text( 'Programs', 'Chương trình' ) ); ?></p>
				<h2><?php echo esc_html( cfh_text( 'Pick your way in.', 'Chọn cách bạn bắt đầu.' ) ); ?></h2>
			</div>
			<div class="cfh-card-grid cfh-card-grid--three">
				<?php foreach ( $programs as $program ) : ?>
					<article class="cfh-program-card">
						<img src="<?php echo esc_url( $program['image'] ); ?>" alt="">
						<div>
							<h3><?php echo esc_html( $program['title'] ); ?></h3>
							<p><?php echo esc_html( $program['copy'] ); ?></p>
						</div>
					</article>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<section id="team" class="cfh-section cfh-section--light">
		<div class="cfh-shell">
			<div class="cfh-section__head">
				<p class="cfh-kicker"><?php echo esc_html( cfh_text( 'Team', 'Đội ngũ' ) ); ?></p>
				<h2><?php echo esc_html( cfh_text( 'Coaches who know your name.', 'Coach nhớ tên và hiểu mục tiêu của bạn.' ) ); ?></h2>
			</div>
			<div class="cfh-card-grid cfh-team-grid">
				<?php foreach ( $team as $member ) : ?>
					<article class="cfh-team-card <?php echo ! empty( $member['soon'] ) ? 'is-soon' : ''; ?>">
						<div class="cfh-team-card__mark"><?php echo esc_html( ! empty( $member['soon'] ) ? 'SOON' : 'CFH' ); ?></div>
						<h3><?php echo esc_html( $member['name'] ); ?></h3>
						<p class="cfh-team-card__role"><?php echo esc_html( $member['role'] ); ?></p>
						<p><?php echo esc_html( $member['bio'] ); ?></p>
					</article>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<section id="schedule" class="cfh-section cfh-section--dark">
		<div class="cfh-shell">
			<div class="cfh-section__head">
				<p class="cfh-kicker"><?php echo esc_html( cfh_text( 'Schedule', 'Lịch tập' ) ); ?></p>
				<h2><?php echo esc_html( cfh_text( 'Find today. Train today.', 'Xem hôm nay. Tập hôm nay.' ) ); ?></h2>
				<p><?php echo esc_html( cfh_text( 'Open gym access is available outside class hours. Schedule should be confirmed before launch.', 'Open gym có ngoài giờ lớp. Lịch cần xác nhận lại trước khi launch.' ) ); ?></p>
			</div>

			<div class="cfh-schedule-table" aria-label="<?php echo esc_attr( cfh_text( 'Class schedule table', 'Bảng lịch tập' ) ); ?>">
				<?php foreach ( $schedule as $day_num => $day ) : ?>
					<div class="cfh-schedule-day">
						<h3><?php echo esc_html( $day['label'] ); ?></h3>
						<?php foreach ( $day['items'] as $item ) : ?>
							<div class="cfh-time-row">
								<strong><?php echo esc_html( $item[0] ); ?></strong>
								<span><?php echo esc_html( $item[1] ); ?></span>
								<?php if ( ! empty( $item[2] ) && 'women' === $item[2] ) : ?>
									<em><?php echo esc_html( cfh_text( 'Women', 'Nữ' ) ); ?></em>
								<?php endif; ?>
							</div>
						<?php endforeach; ?>
					</div>
				<?php endforeach; ?>
			</div>

			<div class="cfh-schedule-accordion">
				<?php foreach ( $schedule as $day_num => $day ) : ?>
					<details class="cfh-day-accordion" data-day="<?php echo esc_attr( $day_num ); ?>">
						<summary><?php echo esc_html( $day['label'] ); ?></summary>
						<div class="cfh-day-accordion__panel">
							<?php foreach ( $day['items'] as $item ) : ?>
								<div class="cfh-mobile-time">
									<strong><?php echo esc_html( $item[0] ); ?></strong>
									<span><?php echo esc_html( $item[1] ); ?></span>
									<?php if ( ! empty( $item[2] ) && 'women' === $item[2] ) : ?>
										<em><?php echo esc_html( cfh_text( 'Women class', 'Lớp nữ' ) ); ?></em>
									<?php endif; ?>
								</div>
							<?php endforeach; ?>
						</div>
					</details>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<section id="reviews" class="cfh-section cfh-section--light">
		<div class="cfh-shell">
			<div class="cfh-section__head">
				<p class="cfh-kicker"><?php echo esc_html( cfh_text( 'Reviews', 'Đánh giá' ) ); ?></p>
				<h2><?php echo esc_html( cfh_text( 'Real people. Real results.', 'Người thật. Kết quả thật.' ) ); ?></h2>
			</div>
			<div class="cfh-testimonials" aria-label="<?php echo esc_attr( cfh_text( 'Member reviews', 'Đánh giá hội viên' ) ); ?>">
				<?php foreach ( $testimonials as $testimonial ) : ?>
					<figure class="cfh-testimonial">
						<span aria-hidden="true">"</span>
						<blockquote><?php echo esc_html( $testimonial['quote'] ); ?></blockquote>
						<figcaption><?php echo esc_html( $testimonial['name'] ); ?></figcaption>
					</figure>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<section id="signup" class="cfh-signup">
		<div class="cfh-shell cfh-signup__inner">
			<div>
				<p class="cfh-kicker"><?php echo esc_html( cfh_text( 'Sign up now', 'Đăng ký ngay' ) ); ?></p>
				<h2><?php echo esc_html( cfh_text( 'Book the next class before you talk yourself out of it.', 'Đặt buổi tập tiếp theo trước khi bạn tự trì hoãn.' ) ); ?></h2>
			</div>
			<div class="cfh-cta-row">
				<a class="cfh-btn cfh-btn--primary" href="<?php echo esc_url( $booking_url ); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html( cfh_text( 'Book a class', 'Đặt lịch tập' ) ); ?></a>
				<a class="cfh-btn cfh-btn--ghost cfh-btn--ghost-light" href="<?php echo esc_url( $whatsapp_url ); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html( cfh_text( 'WhatsApp', 'WhatsApp' ) ); ?></a>
			</div>
		</div>
	</section>

	<footer id="contact" class="cfh-footer">
		<div class="cfh-shell cfh-footer__grid">
			<div>
				<img src="<?php echo esc_url( $logo ); ?>" alt="CrossFit Harbour logo">
				<p><?php echo esc_html( cfh_text( 'Personal Training · Group Classes · Open Gym', 'Huấn luyện cá nhân · Lớp nhóm · Open Gym' ) ); ?></p>
			</div>
			<div>
				<h2><?php echo esc_html( cfh_text( 'Contact us', 'Liên hệ' ) ); ?></h2>
				<ul class="cfh-contact-list">
					<li><a href="<?php echo esc_url( $whatsapp_url ); ?>" target="_blank" rel="noopener noreferrer">WhatsApp: <?php echo esc_html( $phone ); ?></a></li>
					<li><a href="mailto:<?php echo esc_attr( $email ); ?>"><?php echo esc_html( $email ); ?></a></li>
					<li><a href="<?php echo esc_url( $instagram ); ?>" target="_blank" rel="noopener noreferrer">Instagram</a> · <a href="<?php echo esc_url( $facebook ); ?>" target="_blank" rel="noopener noreferrer">Facebook</a></li>
					<li><a href="<?php echo esc_url( $map_url ); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html( $address ); ?></a></li>
				</ul>
			</div>
		</div>
	</footer>
</main>

<div class="cfh-mobile-cta" data-cfh-mobile-cta aria-label="<?php echo esc_attr( cfh_text( 'Booking actions', 'Hành động đặt lịch' ) ); ?>">
	<a class="cfh-mobile-cta__book" href="<?php echo esc_url( $booking_url ); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html( cfh_text( 'Book a class', 'Đặt lịch tập' ) ); ?></a>
	<a class="cfh-mobile-cta__wa" href="<?php echo esc_url( $whatsapp_url ); ?>" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp">WA</a>
</div>

<?php wp_footer(); ?>
</body>
</html>
