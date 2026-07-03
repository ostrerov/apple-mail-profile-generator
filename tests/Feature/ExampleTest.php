<?php

test('the application returns a successful response', function () {
    $this->withoutVite();

    $this->get('/')->assertSuccessful();
});
