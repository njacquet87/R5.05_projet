<?php

namespace App\Form;

use App\Entity\Collect;
use App\Entity\JeuVideo;
use App\Entity\Utilisateur;
use App\Enum\StatutJeuEnum;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\DateTimeType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\EnumType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

/**
 * Classe de formulaire de gestion de collection de JV
 */
class CollectType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('utilisateur', EntityType::class, [
                'class' => Utilisateur::class,
                'choice_label' => fn(Utilisateur $utilisateur) => '[' . $utilisateur->getPseudo() . '] ' . $utilisateur->getPrenom() . ' ' . $utilisateur->getNom(),
                'label' => 'Utilisateur',
                'placeholder' => 'Choisir un utilisateur',
            ])
            ->add('jeuVideo', EntityType::class, [
                'class' => JeuVideo::class,
                'choice_label' => 'titre',
                'label' => 'Jeu vidéo',
                'placeholder' => 'Choisir un jeu vidéo',
            ])
            ->add('statut', EnumType::class, [
                'class' => StatutJeuEnum::class,
                'choice_label' => fn(StatutJeuEnum $choice) => $choice->getLabel(),
                'label' => 'Statut du jeu',
            ])
            ->add('dateModifStatut', DateTimeType::class, [
                'label' => 'Date de modification du statut',
                'widget' => 'single_text',
            ])
            ->add('prixAchat', NumberType::class, [
                'label' => 'Prix d\'achat (€)',
                'required' => false,
                'scale' => 2,
                'html5' => true,
                'attr' => [
                    'min' => '0',
                    'step' => '0.01',
                ],
            ])
            ->add('dateAchat', DateType::class, [
                'label' => 'Date d\'achat',
                'widget' => 'single_text',
                'required' => false,
            ])
            ->add('commentaire', TextareaType::class, [
                'label' => 'Commentaire',
                'required' => false,
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Collect::class,
        ]);
    }
}
