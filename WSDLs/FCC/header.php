<?PHP  
$SOAPHeader='<soapenv:Header > 
                <wsse:Security soapenv:mustUnderstand="1"> 
                        <wsse:UsernameToken wsu:Id="UsernameToken-66CE9BA9846CAA2D3A142470198291649"> 
                                <wsse:Username>'.$settings["FCC_username"].'</wsse:Username> 
                                <wsse:Password Type="http://docs.oasis-open.org/wss/2004/01/oasis-200401-wss-username-token-profile-1.0#PasswordText">'.$settings["FCC_password"].'</wsse:Password> 
                        </wsse:UsernameToken> 
                </wsse:Security> 
        </soapenv:Header>';
?>