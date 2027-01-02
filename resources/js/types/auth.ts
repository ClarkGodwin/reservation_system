/**
 * Any modification here has to match the User.php model
 */

export type User = {
    id: number;
    name: string;
    email: string;
    role: UserRoleEnum;
    note: number;
    avatar?: string;
    email_verified_at: string | null;
    created_at: string;
    updated_at: string;
};

export type Auth = {
    user: User;
};

export enum UserRoleEnum { //it has to match the UserRoleEnum.php file in app/Enum folder
    Client = 'client',
    Vendor = 'vendor',
    Admin = 'admin',
}
