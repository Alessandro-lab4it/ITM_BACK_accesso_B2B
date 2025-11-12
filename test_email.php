<?php


		$mailTo = "michele.vicentini71@gmail.com";
		$subject="Prova invio email da server101";
		$message="Messaggio di prova";

        $mail_sent = @mail($mailTo, $subject, $message);

        var_export($mail_sent);

?>