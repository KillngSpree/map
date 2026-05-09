package com.fleettrack.model;

import com.fleettrack.model.enums.GeofenceType;
import jakarta.persistence.*;
import lombok.Getter;
import lombok.Setter;
import org.springframework.data.annotation.CreatedDate;
import org.springframework.data.jpa.domain.support.AuditingEntityListener;

import java.time.LocalDateTime;

@Entity
@Table(name = "geofences")
@Getter
@Setter
@EntityListeners(AuditingEntityListener.class)
public class Geofence {

    @Id
    @GeneratedValue(strategy = GenerationType.IDENTITY)
    private Long id;

    @Column(nullable = false)
    private String name;

    @Enumerated(EnumType.STRING)
    @Column(nullable = false)
    private GeofenceType type = GeofenceType.CIRCLE;

    @Column(name = "center_latitude")
    private Double centerLatitude;

    @Column(name = "center_longitude")
    private Double centerLongitude;

    private Float radius; // meters

    @Column(name = "polygon_coordinates", length = 65535)
    private String polygonCoordinates;

    @Column(length = 7)
    private String color = "#4f46e5";

    @Column(name = "is_active", nullable = false)
    private boolean isActive = true;

    @CreatedDate
    @Column(name = "created_at", updatable = false)
    private LocalDateTime createdAt;
}
