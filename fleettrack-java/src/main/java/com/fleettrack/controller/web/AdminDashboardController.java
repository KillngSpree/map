package com.fleettrack.controller.web;

import com.fleettrack.repository.DriverRepository;
import com.fleettrack.repository.GeofenceRepository;
import com.fleettrack.repository.TripRepository;
import lombok.RequiredArgsConstructor;
import org.springframework.stereotype.Controller;
import org.springframework.ui.Model;
import org.springframework.web.bind.annotation.GetMapping;
import org.springframework.web.bind.annotation.RequestMapping;

@Controller
@RequestMapping("/admin")
@RequiredArgsConstructor
public class AdminDashboardController {

    private final DriverRepository driverRepository;
    private final TripRepository tripRepository;
    private final GeofenceRepository geofenceRepository;

    @GetMapping("/dashboard")
    public String dashboard(Model model) {
        model.addAttribute("totalDrivers", driverRepository.count());
        model.addAttribute("sosAlerts", driverRepository.findBySosActiveTrue().size());
        model.addAttribute("totalTrips", tripRepository.count());
        model.addAttribute("activePage", "dashboard");
        return "admin/dashboard";
    }

    @GetMapping("/map")
    public String map(Model model) {
        model.addAttribute("drivers", driverRepository.findAll());
        model.addAttribute("geofences", geofenceRepository.findAll());
        model.addAttribute("activePage", "map");
        return "admin/map";
    }
}
