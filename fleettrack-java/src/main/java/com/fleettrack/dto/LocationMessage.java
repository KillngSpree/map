package com.fleettrack.dto;

import lombok.AllArgsConstructor;
import lombok.Data;
import lombok.NoArgsConstructor;

@Data
@NoArgsConstructor
@AllArgsConstructor
public class LocationMessage {
    private Long driverId;
    private Double latitude;
    private Double longitude;
    private Float speed;
    private Float heading;
}
