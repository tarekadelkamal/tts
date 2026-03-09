<?PHP  
$reopenFCCTicket ='<web:reopenFCCTicketRequest>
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
      </web:reopenFCCTicketRequest>
';
?>