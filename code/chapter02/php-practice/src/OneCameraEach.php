<?php

declare(strict_types=1);

namespace GearLibrary\Practice;

/**
 * Nobody takes two cameras home.
 */
#[LendingRule(id: 'one_camera_each', label: 'One camera for each person')]
class OneCameraEach {}
