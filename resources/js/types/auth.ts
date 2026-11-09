export type User = {
    id: number;
    name: string;
    email: string;
    avatar?: string;
    role?: UserRoleEnum;
    email_verified_at: string | null;
    created_at: string;
    updated_at: string;
};

export type Auth = {
    user: User;
};

export enum UserRoleEnum {
    Client = 'client',
    Vendor = 'vendor',
    Admin = 'admin',
}
