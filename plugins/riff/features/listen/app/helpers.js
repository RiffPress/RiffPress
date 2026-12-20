/* What every module of the app shares, all of it the player's own: escaping for markup the app
 * writes, a sprintf, JSON and storage that never throw, a route's address and a picture's average
 * colour. The app has no helper of its own; one it needs goes in the player's, and is named here. */

export {
	average,
	drop,
	esc,
	fmt,
	parse,
	passHeader,
	read,
	route,
	write,
} from 'riff-player/helpers';
