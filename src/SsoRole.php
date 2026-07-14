<?php

namespace UnimontesCead\SsoClient;

/**
 * Every role the SSO can assign to a user (see the SSO's own `App\Enums\Role`
 * — this is a deliberate copy of that contract, not a shared dependency,
 * since this package can't reach into the SSO's own codebase). The backing
 * int is what the SSO persists and returns in `SsoUserRole::$value`, so it's
 * what you should match/store when correlating SSO roles against your own
 * local roles.
 */
enum SsoRole: int
{
    case Administrador = 1;
    case CoordenadorGeral = 2;
    case EquipeMultidisciplinar = 3;
    case EquipePedagogica = 4;
    case EquipeDeMonitoramento = 5;
    case CoordenadorDeCurso = 6;
    case CoordenadorDeTutoria = 7;
    case Professor = 8;
    case Tutor = 9;
    case Aluno = 10;

    public function label(): string
    {
        return match ($this) {
            self::Administrador => 'Administrador',
            self::CoordenadorGeral => 'Coordenador geral',
            self::EquipeMultidisciplinar => 'Equipe multidisplinar',
            self::EquipePedagogica => 'Equipe pedagógica',
            self::EquipeDeMonitoramento => 'Equipe de monitoramento',
            self::CoordenadorDeCurso => 'Coordenador de curso',
            self::CoordenadorDeTutoria => 'Coordenador de tutoria',
            self::Professor => 'Professor',
            self::Tutor => 'Tutor',
            self::Aluno => 'Aluno',
        };
    }
}
