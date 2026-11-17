<?php

namespace Crm\FamilyModule\Forms;

use Crm\ApplicationModule\Models\DataProvider\DataProviderManager;
use Crm\ApplicationModule\UI\Form;
use Crm\FamilyModule\DataProviders\EmailFormDataProviderInterface;
use Nette\Localization\Translator;
use Tomaj\Form\Renderer\BootstrapRenderer;

class SignInFormFactory
{
    public function __construct(
        private readonly Translator $translator,
        private readonly DataProviderManager $dataProviderManager,
    ) {
    }

    public function create(?string $email = null): Form
    {
        $form = new Form();
        $form->setTranslator($this->translator);
        $form->setRenderer(new BootstrapRenderer());
        $form->addText('username', 'family.frontend.new.form.email')
            ->setHtmlType('email')
            ->setHtmlAttribute('autofocus')
            ->setRequired('family.frontend.new.form.email_required')
            ->setHtmlAttribute('placeholder', 'family.frontend.new.form.email_placeholder');

        $form->addPassword('password', 'family.frontend.signin.form.password')
            ->setRequired('family.frontend.signin.form.password_required')
            ->setHtmlAttribute('placeholder', 'family.frontend.signin.form.password_placeholder');

        // this (sign in) form is shown instead of email form to users with existing account
        // it should contain same inputs added by provided in registration form (terms; subscribe to newsletter, etc)
        /** @var EmailFormDataProviderInterface[] $providers */
        $providers = $this->dataProviderManager->getProviders('family.dataprovider.email_form', EmailFormDataProviderInterface::class);
        foreach ($providers as $provider) {
            $form = $provider->provide(['form' => $form]);
        }

        $form->addSubmit('send', 'family.frontend.signin.form.submit');

        if ($email) {
            $form->setDefaults(['username' => $email]);
        }

        return $form;
    }
}
