<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerTest\Zed\CompanyBusinessUnitGui\Communication\Form;

use Codeception\Test\Unit;
use Spryker\Service\UtilSanitizeXss\UtilSanitizeXssService;
use Spryker\Zed\CompanyBusinessUnitGui\Communication\Form\CompanyBusinessUnitForm;
use Spryker\Zed\CompanyBusinessUnitGui\CompanyBusinessUnitGuiDependencyProvider;
use Spryker\Zed\Gui\Communication\Form\Type\Extension\SanitizeXssTypeExtension;
use Spryker\Zed\Gui\Dependency\Service\GuiToUtilSanitizeXssServiceBridge;
use SprykerTest\Zed\CompanyBusinessUnitGui\CompanyBusinessUnitGuiBusinessTester;
use Symfony\Component\Form\Extension\Validator\ValidatorExtension;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\Form\Forms;
use Symfony\Component\Validator\Validation;

/**
 * Auto-generated group annotations
 *
 * @group SprykerTest
 * @group Zed
 * @group CompanyBusinessUnitGui
 * @group Communication
 * @group Form
 * @group CompanyBusinessUnitFormTest
 * Add your own group annotations below this line
 */
class CompanyBusinessUnitFormTest extends Unit
{
    protected const string BUSINESS_UNIT_NAME_WITH_MARKUP = '<img src=x onerror=alert(1)>XSS-CHECK';

    protected const string BUSINESS_UNIT_NAME_WITHOUT_MARKUP = 'Pump & Co "North" #2';

    protected CompanyBusinessUnitGuiBusinessTester $tester;

    public function testGivenNameWithScriptableMarkupWhenFormIsSubmittedThenNameIsSanitized(): void
    {
        // Arrange
        $companyBusinessUnitForm = $this->createCompanyBusinessUnitForm();

        // Act
        $companyBusinessUnitForm->submit([CompanyBusinessUnitForm::FIELD_NAME => static::BUSINESS_UNIT_NAME_WITH_MARKUP]);

        // Assert
        $name = (string)$companyBusinessUnitForm->get(CompanyBusinessUnitForm::FIELD_NAME)->getData();
        $this->assertStringNotContainsString('onerror', $name);
        $this->assertStringContainsString('XSS-CHECK', $name);
    }

    public function testGivenNameWithoutMarkupWhenFormIsSubmittedThenNameIsUnchanged(): void
    {
        // Arrange
        $companyBusinessUnitForm = $this->createCompanyBusinessUnitForm();

        // Act
        $companyBusinessUnitForm->submit([CompanyBusinessUnitForm::FIELD_NAME => static::BUSINESS_UNIT_NAME_WITHOUT_MARKUP]);

        // Assert
        $this->assertSame(static::BUSINESS_UNIT_NAME_WITHOUT_MARKUP, $companyBusinessUnitForm->get(CompanyBusinessUnitForm::FIELD_NAME)->getData());
    }

    protected function createCompanyBusinessUnitForm(): FormInterface
    {
        $this->tester->setDependency(CompanyBusinessUnitGuiDependencyProvider::COMPANY_BUSINESS_UNIT_FORM_EXPANDER_PLUGINS, []);

        return Forms::createFormFactoryBuilder()
            ->addExtension(new ValidatorExtension(Validation::createValidator()))
            ->addTypeExtension(new SanitizeXssTypeExtension(new GuiToUtilSanitizeXssServiceBridge(new UtilSanitizeXssService())))
            ->getFormFactory()
            ->create(CompanyBusinessUnitForm::class);
    }
}
