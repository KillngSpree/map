package com.fleettrack.controller.web;

import com.fleettrack.model.User;
import org.springframework.security.core.annotation.AuthenticationPrincipal;
import org.springframework.stereotype.Controller;
import org.springframework.ui.Model;
import org.springframework.web.bind.annotation.GetMapping;
import org.springframework.web.bind.annotation.RequestMapping;

@Controller
@RequestMapping("/driver")
public class DriverDashboardController {

    @GetMapping("/map")
    public String map(@AuthenticationPrincipal User user, Model model) {
        model.addAttribute("driverId", user.getId()); // Using userId as driverId for simplicity in UI, proper way is via Driver table
        return "driver/map";
    }

    @GetMapping("/profile")
    public String profile() {
        return "driver/profile";
    }

    @GetMapping("/trips")
    public String trips() {
        return "driver/trips";
    }
}
