<?php

namespace Tests\Unit;

use App\Models\Passation;
use Tests\TestCase;

class PassationBootTest extends TestCase
{
    public function test_passation_model_has_boot_method()
    {
        // Test that the Passation model has the boot method implemented
        $reflectionClass = new \ReflectionClass(Passation::class);
        $this->assertTrue($reflectionClass->hasMethod('boot'));

        $bootMethod = $reflectionClass->getMethod('boot');
        $this->assertTrue($bootMethod->isProtected() || $bootMethod->isPublic());
    }

    public function test_passation_model_has_proper_fillable_attributes()
    {
        $passation = new Passation();
        $fillable = $passation->getFillable();

        // Check that required attributes are fillable
        $this->assertContains('nom_patient', $fillable);
        $this->assertContains('date_passation', $fillable);
        $this->assertContains('user_id', $fillable);
    }

    public function test_passation_model_has_proper_date_casts()
    {
        $passation = new Passation();
        $casts = $passation->getCasts();

        // Check that date_passation is properly cast as datetime
        $this->assertArrayHasKey('date_passation', $casts);
        $this->assertEquals('datetime', $casts['date_passation']);

        // Test that the model can handle date casting by creating an instance
        $passation->date_passation = '2024-01-01 12:00:00';
        $this->assertInstanceOf(\Carbon\Carbon::class, $passation->date_passation);
    }
}
