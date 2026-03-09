<?PHP
$closeFCCTicket =' <web:closeFCCTicketRequest>
         <msgRqHdr>
            <RqUID>'.$RqUID.'</RqUID>
            <ChannelId>FCC</ChannelId>
            <!--Optional:-->
            <ClientDt>?</ClientDt>
         </msgRqHdr>
         <ticketId>
            <id>'.$fcc_id_res.'</id>
            <systemId>FCC</systemId>
         </ticketId>
         <customerNoAnswerFlag>?</customerNoAnswerFlag>
         <interruptFlag>'.$interruptFlag.'</interruptFlag>
         <closeCode>'.$close_code.'</closeCode>
      </web:closeFCCTicketRequest>
';

?>