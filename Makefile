wtf:
	podman build -t my-php-apache .
	podman run -p 8000:80 --name my-php-apache --network tictactoe-net --replace  my-php-apache:latest
	podman run --name redis --network tictactoe-net --replace redis:8.2.1