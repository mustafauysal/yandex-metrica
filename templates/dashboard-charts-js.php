<?php defined( 'ABSPATH' ) or die(); ?>

<script type="text/javascript">
	jQuery(document).ready(function ($) {
		<?php if( ! is_array( $statical_data ) || empty( $statical_data ) ) { ?>
		$('#metrica-graph').hide();
		$('#metrica-graph-warning').html("<p><?php echo esc_js( __( 'Sorry, couldn\'t draw graph for selected period, please try different time period.', 'yandex-metrica' ) ); ?></p>");
		<?php } else { ?>

		window.chartColors = {
			red: 'rgb(255, 99, 132)',
			orange: 'rgb(255, 159, 64)',
			yellow: 'rgb(255, 205, 86)',
			green: 'rgb(75, 192, 192)',
			blue: 'rgb(54, 162, 235)',
			purple: 'rgb(153, 102, 255)',
			grey: 'rgb(201, 203, 207)'
		};

		var data = {
			labels: [
				<?php
				// use WordPress' date function date_i18n instead of the php's date. Because localization matters...
				$date_format = ( $this->period != "monthly" ? 'D' : 'd M' );
				foreach(  $statical_data as $date => $stats_item ){
					echo "'" . esc_js( date_i18n( $date_format, strtotime( $date ) ) ) . "',";
				}
				?>
			],

			datasets: [
				{
					label: "<?php echo esc_js( __( 'Pageviews', 'yandex-metrica' ) ); ?>",
					backgroundColor: window.chartColors.blue,
					borderColor: window.chartColors.blue,
					fill: false,
					data : [
						<?php foreach( $statical_data as $item){
						echo absint( $item["pageviews"] ) . ",";
					};?>
					]
				},
				{
					label: "<?php echo esc_js( __( 'Visits', 'yandex-metrica' ) ); ?>",
					backgroundColor: window.chartColors.orange,
					borderColor: window.chartColors.orange,
					fill: false,
					data: [
						<?php foreach( $statical_data as $item){
						echo absint( $item["visits"] ) . ",";
					};?>
					]
				},
				{
					label: "<?php echo esc_js( __( 'Unique', 'yandex-metrica' ) ); ?>",
					backgroundColor: window.chartColors.green,
					borderColor: window.chartColors.green,
					fill: false,
					data : [
						<?php foreach( $statical_data as $item){
						echo absint( $item["visitors"] ) . ',';
					};?>
					]
				}
			]
		};

		var context = document.querySelector('#metrica-graph').getContext('2d');

		new Chart(context, {
			type: '<?php echo esc_js( $this->period == "daily" ? 'bar' : 'line' ); ?>',
			data   : data,
			options: {
				responsive: true,
				title     : {
					display: true,
					text   : '<?php echo esc_js( __( 'Metrica Traffic', 'yandex-metrica' ) ); ?>'
				},
				scales: {
					yAxes: [{
						ticks: {
							beginAtZero:true
						}
					}]
				},
				<?php if('daily' !== $this->period):?>
				tooltips: {
					mode: 'index'
				}
				<?php endif;?>
			}
		});


		$("#toggle-metrica-popular-pages").on('click', function () {
			$(".metrica-popular-pages").toggle();
		});

		$("#toggle-metrica-top-referrers").on('click', function () {
			$(".metrica-top-referrers").toggle();
		});

		$("#toggle-metrica-top-searches").on('click', function () {
			$(".metrica-top-searches").toggle();
		});

		<?php } ?>

		$('#yandex_metrica_widget h3.hndle span').append('<span class="postbox-title-action"><a href="http://metrica.yandex.com" class="edit-box open-box"><?php echo esc_js( __( 'View Full Report', 'yandex-metrica' ) ); ?></a></span>');

		$(document).on("change", "#period", function () {
			jQuery.ajax({
				type : 'post',
				url  : 'admin-ajax.php',
				cache: false,
				data : {
					action     : 'metrica_actions',
					period     : $(this).val(),
					_ajax_nonce: '<?php echo esc_js( wp_create_nonce( "yandex-metrica-nonce" ) ); ?>'
				},
				beforeSend: function () {
					jQuery("#metricaloading").html('<img src="<?php echo esc_url( admin_url( "images/wpspin_light.gif" ) ); ?>" />').show();
				},
				success: function (html) {
					jQuery("#metricaloading").hide();
					jQuery('#yandex_metrica_widget .inside').html(html);
					return true;
				}
			});
		});

    });

</script>