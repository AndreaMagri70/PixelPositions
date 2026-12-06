<?php

test('guests can view the registration form', function () {
    $response = $this->get('/register');

    $response->assertOk()
        ->assertSee('Register')
        ->assertSee('name="password_confirmation"', false)
        ->assertSee('action="'.route('register').'"', false)
        ->assertSee('</form>', false);
});
