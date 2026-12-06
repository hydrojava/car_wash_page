<?php

$mailMessage = null;

if (count($_POST))
			{
				////////// SETTINGS //////////
				$email = 'info@reviveautodetailing.je';	// Recipient email address
				$subject = 'Detailing service request';	// Email subject
				$message = '<span class="text text-center">Your message has been sent!</span>';	// Success message
				$error = 'There was an error sending the form.';	// Error message
				$charset = 'UTF-8';	// Character encoding
				//////////////////////////////
				$head =
					"MIME-Version: 1.0\r\n" .
					"Content-Type: text/plain; charset=$charset\r\n" .
					"Content-Transfer-Encoding: 8bit";
				$body = '';
				foreach ($_POST as $name => $value)
				{
					if (is_array($value))
					{
						for ($i = 0; $i < count($value); $i++)
						{
							$body .= "$name=" . (get_magic_quotes_gpc() ? stripslashes($value[$i]) : $value[$i]) . "\r\n";
						}
					}
					else $body .= "$name=" . (get_magic_quotes_gpc() ? stripslashes($value) : $value) . "\r\n";
				}
  
				$mailMessage =  mail($email, "=?$charset?B?" . base64_encode($subject) . "?=", $body, $head) ? $message : $error;
			}