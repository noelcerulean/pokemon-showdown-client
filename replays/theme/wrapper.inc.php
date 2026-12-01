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
	<link rel="stylesheet" href="//fnf-showdown-client.herokuapp.com/style/font-awesome.css?0.1066239084284466" />
	<link rel="stylesheet" href="//fnf-showdown.herokuapp.com/theme/panels.css?0.7363090308512176" />
	<link rel="stylesheet" href="//fnf-showdown.herokuapp.com/theme/main.css?0.8428943683151476" />
	<link rel="stylesheet" href="//fnf-showdown-client.herokuapp.com/style/battle.css?0.33916416643854197" />
	<link rel="stylesheet" href="//fnf-showdown-client.herokuapp.com/style/replay.css?0.25432690980832373" />
	<link rel="stylesheet" href="//fnf-showdown-client.herokuapp.com/style/utilichart.css?0.4965328466281197" />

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
				<li><a class="button nav-first<?php if ($panels->tab === 'home') echo ' cur'; ?>" href="//fnf-showdown.herokuapp.com/?0.3852483465323854"><img src="//fnf-showdown.herokuapp.com/images/pokemonshowdownbeta.png?0.29066387932761095" alt="Pok&eacute;mon Showdown! (beta)" /> Home</a></li>
				<li><a class="button<?php if ($panels->tab === 'pokedex') echo ' cur'; ?>" href="//dex.pokemonshowdown.com/?0.7007708081854622">Pok&eacute;dex</a></li>
				<li><a class="button<?php if ($panels->tab === 'replay') echo ' cur'; ?>" href="/?0.93193293717571">Replays</a></li>
				<li><a class="button<?php if ($panels->tab === 'ladder') echo ' cur'; ?>" href="//fnf-showdown.herokuapp.com/ladder/?0.02129749605490905">Ladder</a></li>
				<li><a class="button nav-last" href="//fnf-showdown.herokuapp.com/forums/?0.5380954007269143">Forum</a></li>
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
	<script src="//fnf-showdown-client.herokuapp.com/js/lib/jquery-1.11.0.min.js?0.8132511808110131"></script>
	<script src="//fnf-showdown-client.herokuapp.com/js/lib/lodash.core.js?0.08310524221435966"></script>
	<script src="//fnf-showdown-client.herokuapp.com/js/lib/backbone.js?0.22244417551908235"></script>
	<script src="//dex.pokemonshowdown.com/js/panels.js?0.009483955731240501"></script>
<?php
}

function ThemeFooterTemplate() {
	global $panels;
?>
<?php $panels->scripts(); ?>

	<script src="//fnf-showdown-client.herokuapp.com/js/lib/jquery-cookie.js?0.8129426140850401"></script>
	<script src="//fnf-showdown-client.herokuapp.com/js/lib/html-sanitizer-minified.js?0.2490966234839317"></script>
	<script src="//fnf-showdown-client.herokuapp.com/js/battle-sound.js?0.23918876931341715"></script>
	<script src="//fnf-showdown-client.herokuapp.com/config/config.js?0.3221618312063702"></script>
	<script src="//fnf-showdown-client.herokuapp.com/js/battledata.js?0.7624122707330792"></script>
	<script src="//fnf-showdown-client.herokuapp.com/data/pokedex-mini.js?0.33412465679652503"></script>
	<script src="//fnf-showdown-client.herokuapp.com/data/pokedex-mini-bw.js?0.019225903932157618"></script>
	<script src="//fnf-showdown-client.herokuapp.com/data/graphics.js?0.04756645733087794"></script>
	<script src="//fnf-showdown-client.herokuapp.com/data/pokedex.js?0.23855950954854832"></script>
	<script src="//fnf-showdown-client.herokuapp.com/data/items.js?0.4667665093465331"></script>
	<script src="//fnf-showdown-client.herokuapp.com/data/moves.js?0.7175719728089703"></script>
	<script src="//fnf-showdown-client.herokuapp.com/data/abilities.js?0.050290679594472754"></script>
	<script src="//fnf-showdown-client.herokuapp.com/data/teambuilder-tables.js?0.25567447865374593"></script>
	<script src="//fnf-showdown-client.herokuapp.com/js/battle-tooltips.js?0.05276623376636391"></script>
	<script src="//fnf-showdown-client.herokuapp.com/js/battle.js?0.3524240361469362"></script>
	<script src="/js/replay.js?51e024e3"></script>

</body></html>
<?php
}
