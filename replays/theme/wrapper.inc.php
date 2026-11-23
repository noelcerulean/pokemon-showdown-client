<?php

if ((substr($_SERVER['REMOTE_ADDR'],0,11) === '69.164.163.') ||
		(substr(@$_SERVER['HTTP_X_FORWARDED_FOR'],0,11) === '69.164.163.')) {
	die('website disabled');
}

/********************************************************************
 * Header
 ********************************************************************/

function ThemeHeaderTemplate() {
	global $panels;
?>
<!DOCTYPE html>
<html><head>

	<meta charset="utf-8" />

	<title><?php if ($panels->pagetitle) echo htmlspecialchars($panels->pagetitle).' - '; ?>Pok&eacute;mon Showdown</title>

<?php if ($panels->pagedescription) { ?>
	<meta name="description" content="<?php echo htmlspecialchars($panels->pagedescription); ?>" />
<?php } ?>

	<meta http-equiv="X-UA-Compatible" content="IE=Edge,chrome=IE8" />
	<link rel="stylesheet" href="//fnf-showdown-client.herokuapp.com/style/font-awesome.css?0.048362316230347036" />
	<link rel="stylesheet" href="//fnf-showdown.herokuapp.com/theme/panels.css?0.36176265653508766" />
	<link rel="stylesheet" href="//fnf-showdown.herokuapp.com/theme/main.css?0.7864639282499325" />
	<link rel="stylesheet" href="//fnf-showdown-client.herokuapp.com/style/battle.css?0.13888367557298897" />
	<link rel="stylesheet" href="//fnf-showdown-client.herokuapp.com/style/replay.css?0.430571498760004" />
	<link rel="stylesheet" href="//fnf-showdown-client.herokuapp.com/style/utilichart.css?0.21046965957337938" />

	<!-- Workarounds for IE bugs to display trees correctly. -->
	<!--[if lte IE 6]><style> li.tree { height: 1px; } </style><![endif]-->
	<!--[if IE 7]><style> li.tree { zoom: 1; } </style><![endif]-->

	<script type="text/javascript">
		var _gaq = _gaq || [];
		_gaq.push(['_setAccount', 'UA-26211653-1']);
		_gaq.push(['_setDomainName', 'pokemonshowdown.com']);
		_gaq.push(['_setAllowLinker', true]);
		_gaq.push(['_trackPageview']);

		(function() {
			var ga = document.createElement('script'); ga.type = 'text/javascript'; ga.async = true;
			ga.src = ('https:' == document.location.protocol ? 'https://ssl' : 'http://www') + '.google-analytics.com/ga.js';
			var s = document.getElementsByTagName('script')[0]; s.parentNode.insertBefore(ga, s);
		})();
	</script>
</head><body>

	<div class="pfx-topbar">
		<div class="header">
			<ul class="nav">
				<li><a class="button nav-first<?php if ($panels->tab === 'home') echo ' cur'; ?>" href="//fnf-showdown.herokuapp.com/?0.00319759316535817"><img src="//fnf-showdown.herokuapp.com/images/pokemonshowdownbeta.png?0.0684642962699128" alt="Pok&eacute;mon Showdown! (beta)" /> Home</a></li>
				<li><a class="button<?php if ($panels->tab === 'pokedex') echo ' cur'; ?>" href="//dex.pokemonshowdown.com/?0.20678080884852146">Pok&eacute;dex</a></li>
				<li><a class="button<?php if ($panels->tab === 'replay') echo ' cur'; ?>" href="/?0.159083015199589">Replays</a></li>
				<li><a class="button<?php if ($panels->tab === 'ladder') echo ' cur'; ?>" href="//fnf-showdown.herokuapp.com/ladder/?0.8908408844583242">Ladder</a></li>
				<li><a class="button nav-last" href="//fnf-showdown.herokuapp.com/forums/?0.980973627227285">Forum</a></li>
			</ul>
			<ul class="nav nav-play">
				<li><a class="button greenbutton nav-first nav-last" href="http://play.pokemonshowdown.com/">Play</a></li>
			</ul>
			<div style="clear:both"></div>
		</div>
	</div>
<?php
}

/********************************************************************
 * Footer
 ********************************************************************/

function ThemeScriptsTemplate() {
?>
	<script src="//fnf-showdown-client.herokuapp.com/js/lib/jquery-1.11.0.min.js?0.53137178307366"></script>
	<script src="//fnf-showdown-client.herokuapp.com/js/lib/lodash.core.js?0.7660894055020123"></script>
	<script src="//fnf-showdown-client.herokuapp.com/js/lib/backbone.js?0.4715020901893331"></script>
	<script src="//dex.pokemonshowdown.com/js/panels.js?0.6226444411146093"></script>
<?php
}

function ThemeFooterTemplate() {
	global $panels;
?>
<?php $panels->scripts(); ?>

	<script src="//fnf-showdown-client.herokuapp.com/js/lib/jquery-cookie.js?0.6547146142892144"></script>
	<script src="//fnf-showdown-client.herokuapp.com/js/lib/html-sanitizer-minified.js?0.4887193766815734"></script>
	<script src="//fnf-showdown-client.herokuapp.com/js/battle-sound.js?0.36394101738646856"></script>
	<script src="//fnf-showdown-client.herokuapp.com/config/config.js?0.08983531165161118"></script>
	<script src="//fnf-showdown-client.herokuapp.com/js/battledata.js?0.3648686514868773"></script>
	<script src="//fnf-showdown-client.herokuapp.com/data/pokedex-mini.js?0.14863889552803233"></script>
	<script src="//fnf-showdown-client.herokuapp.com/data/pokedex-mini-bw.js?0.6656492729725508"></script>
	<script src="//fnf-showdown-client.herokuapp.com/data/graphics.js?0.9238315079904967"></script>
	<script src="//fnf-showdown-client.herokuapp.com/data/pokedex.js?0.10624508458754578"></script>
	<script src="//fnf-showdown-client.herokuapp.com/data/items.js?0.0368939632376335"></script>
	<script src="//fnf-showdown-client.herokuapp.com/data/moves.js?0.8969713411586435"></script>
	<script src="//fnf-showdown-client.herokuapp.com/data/abilities.js?0.2255968848163118"></script>
	<script src="//fnf-showdown-client.herokuapp.com/data/teambuilder-tables.js?0.16916799129404247"></script>
	<script src="//fnf-showdown-client.herokuapp.com/js/battle-tooltips.js?0.8809485375168075"></script>
	<script src="//fnf-showdown-client.herokuapp.com/js/battle.js?0.07966349957853613"></script>
	<script src="/js/replay.js?51e024e3"></script>

</body></html>
<?php
}
