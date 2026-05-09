package com.fleettrack.controller.api;

import com.fleettrack.dto.LocationMessage;
import org.springframework.messaging.handler.annotation.MessageMapping;
import org.springframework.messaging.handler.annotation.SendTo;
import org.springframework.stereotype.Controller;

@Controller
public class WebSocketController {

    @MessageMapping("/sos")
    @SendTo("/topic/sos")
    public String handleSos(String message) {
        // Will broadcast the SOS payload to all subscribers of /topic/sos
        return message; 
    }
}
